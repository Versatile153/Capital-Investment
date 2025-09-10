<?php

namespace App\Http\Controllers;
use Auth;
use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\Investment;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail; 
use App\Mail\DepositCreated; 
use App\Mail\ReferralBonusMail;
use Illuminate\Support\Facades\Session;



class DepositController extends Controller
{
    public function showDeposits(Request $request)
{
    // Get total pending deposits
    $totalPendingDeposits = Deposit::where('user_id', auth()->id())
        ->where('status', 'pending')
        ->sum('amount');
    
    // Get total approved deposits
    $totalApprovedDeposits = $this->getTotalApprovedDeposits();
    
    // Filter recent deposits by date if provided
$query = Deposit::where('user_id', auth()->id())
    ->where('amount', '>', 0) // Fetch only positive values
    ->orderBy('created_at', 'desc');

    
    // Apply date range filter if start_date and end_date are provided
    if ($request->has('start_date') && $request->has('end_date')) {
        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date)->endOfDay(); // Include entire end date

        $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    // Get the filtered recent deposits
    $recentDeposits = $query->get();

    // Return the view with the data
    return view('pages.deposit', compact('totalApprovedDeposits', 'totalPendingDeposits', 'recentDeposits'));
}


public function store(Request $request)
{
    // Validate the request input
    $request->validate([
        'amount' => 'required|numeric|min:500',
        'payment_method' => 'required|string',
    ]);

    // Create the deposit record
    $deposit = Deposit::create([
        'user_id' => auth()->id(),
        'amount' => $request->amount,
        'payment_method' => $request->payment_method,
        'status' => 'pending', // Assuming status is 'pending' initially
    ]);

    // Store the deposit ID in the session
    session(['deposit_id' => $deposit->id]);

    // Send email notification to the user
    try {
        Mail::to(auth()->user()->email)->send(new DepositCreated($deposit));
    } catch (\Exception $e) {
        // Log the error if email fails
        \Log::error('Failed to send deposit email: ' . $e->getMessage());
    }

    // Redirect based on payment method, passing deposit ID and amount
    switch ($request->payment_method) {
        case 'bank_transfer':
            return redirect()->route('bank.transfer', [
                'id' => $deposit->id,
                'amount' => $deposit->amount,
            ])->with([
                'deposit_success' => 'Please pay via BTC form in this page to confirm your deposit A confirmation email has been sent to you.'
            ]);

        case 'credit_card':
            return redirect()->route('credit.card.payment', [
                'id' => $deposit->id,
                'amount' => $deposit->amount,
            ])->with([
                'deposit_success' => 'Your deposit request is being processed. Please complete your payment via ETH. A confirmation email has been sent to you.'
            ]);

        case 'mobile_money':
            return redirect()->route('mobile.money.payment', [
                'id' => $deposit->id,
                'amount' => $deposit->amount,
            ])->with([
                'deposit_success' => 'Your deposit request is being processed. Please complete your payment via SOLANA. A confirmation email has been sent to you.'
            ]);


 case 'USDC ETH':
            return redirect()->route('usdceth', [
                'id' => $deposit->id,
                'amount' => $deposit->amount,
            ])->with([
                'deposit_success' => 'Your deposit request is being processed. Please complete your payment via USDC ETH below. A confirmation email has been sent to you.'
            ]);
            
             case 'XRP':
            return redirect()->route('xrp', [
                'id' => $deposit->id,
                'amount' => $deposit->amount,
            ])->with([
                'deposit_success' => 'Your deposit request is being processed. Please complete your payment via XRP below. A confirmation email has been sent to you.'
            ]);
            
            
             case 'USDT ETH':
            return redirect()->route('usdteth', [
                'id' => $deposit->id,
                'amount' => $deposit->amount,
            ])->with([
                'deposit_success' => 'Your deposit request is being processed. Please complete your payment via USDT ETH below. A confirmation email has been sent to you.'
            ]);
            
            
            case 'Dogecoin':
            return redirect()->route('dog', [
                'id' => $deposit->id,
                'amount' => $deposit->amount,
            ])->with([
                'deposit_success' => 'Your deposit request is being processed. Please complete your payment via Dogecoin below. A confirmation email has been sent to you.'
            ]);
            
            case 'USDC SOL':
            return redirect()->route('usdcsol', [
                'id' => $deposit->id,
                'amount' => $deposit->amount,
            ])->with([
                'deposit_success' => 'Your deposit request is being processed. Please complete your payment via USDC SOL below. A confirmation email has been sent to you.'
            ]);
            
            
            
        default:
            // Handle invalid payment methods
            return redirect()->back()->with('deposit_error', 'Invalid payment method selected.');
    }
}

public function getTotalApprovedDeposits()
{
    // Sum the 'amount' field of all approved deposits for the logged-in user
    $totalApprovedDeposits = Deposit::where('user_id', auth()->id())
        ->where('status', 'approved')
        ->sum('amount');

    return $totalApprovedDeposits;
}




public function refs()
{
    $user = Auth::user(); // Get the logged-in user

    // Find all users referred by the logged-in user
    $referredUsers = User::where('referred_by', $user->id)->get();

    // Fetch the first approved deposit for each referred user and calculate earnings
    $referredUsersWithFirstDeposit = $referredUsers->map(function ($referredUser) {
        $referredUser->first_approved_deposit = Deposit::where('user_id', $referredUser->id)
            ->where('status', 'approved')
            ->orderBy('created_at', 'asc')
            ->first(); // Fetch the earliest approved deposit
        return $referredUser;
    });

    // Calculate total earnings as 3% of each referred user's approved deposit amount
    $totalEarnings = $referredUsersWithFirstDeposit->reduce(function ($carry, $referredUser) {
        $firstApprovedDepositAmount = $referredUser->first_approved_deposit->amount ?? 0;
        return $carry + ($firstApprovedDepositAmount * 0.03); // Add 3% of the approved deposit
    }, 0);

    // Generate a referral link (assuming this is a method in the User model)
    $referralLink = route('register', ['ref' => $user->referral_code]);

    // Pass data to the view
    return view('pages.ref', [
        'referralsCount' => $referredUsers->count(),
        'totalEarnings' => $totalEarnings,
        'referredUsersWithFirstDeposit' => $referredUsersWithFirstDeposit,
        'referralLink' => $referralLink,
        'user' => $user,
    ]);
}


public function showReferralPage()
{
    $user = auth()->user();
   $referralLink = route('register', ['ref' => $user->referral_code]);

    return view('link', compact('referralLink','user'));
}


public function submitcontact(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'message' => 'required|string',
    ]);


if ($validator->fails()) {
            return response()->json(['message' => 'Validation error', 'errors' => $validator->errors()], 422);
        }
  
    Contact::create($request->all());

    return response()->json([
        'success' => true,
        'message' => 'Your message has been sent successfully!',
    ]);
}












public function investnow()
{
    // Get the logged-in user
    $user = auth()->user();

    // Sum of the 'amount' column from the 'deposits' table for the logged-in user
    $totalDeposit = Deposit::where('user_id', $user->id)->where('status', 'approved')->sum('amount');

    // Sum of the 'amount' column from the 'investments' table for the logged-in user
    $totalInvestment = Investment::where('user_id', $user->id)->sum('earnings');

    // Pass the sums to the view
    return view('now', compact('totalDeposit', 'totalInvestment'));
}


public function investkita()
{
    // Get the logged-in user
    $user = auth()->user();

   
    return view('kita');
}





}
