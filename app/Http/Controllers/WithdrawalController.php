<?php
namespace App\Http\Controllers;

use App\Models\Withdrawal;
use App\Models\Wallet;
use App\Models\Investment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Mail\WithdrawalRequestCreated;
use Illuminate\Support\Facades\Mail;

class WithdrawalController extends Controller
{
 public function index(Request $request)
    {
        $user = auth()->user();

        // Default date range (last 30 days)
        $startDate = now()->subDays(30); // 30 days ago
        $endDate = now(); // today

        // If dates are provided in the request, use those
        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
        }
 $totalWinnings = Investment::where('user_id', $user->id)->sum('earnings');
        // Fetch withdrawals with the applied date range filter
        $withdrawals = $user->withdrawals()
                            ->whereBetween('created_at', [$startDate, $endDate])
                            ->latest()
                            ->get();

        // Withdrawal summaries
        $totalWithdrawals = $user->withdrawals()
                                 ->whereBetween('created_at', [$startDate, $endDate])
                                 ->sum('amount');
        $approvedWithdrawals = $user->withdrawals()
                                    ->where('status', 'approved')
                                    ->whereBetween('created_at', [$startDate, $endDate])
                                    ->sum('amount');
        $pendingWithdrawals = $user->withdrawals()
                                   ->where('status', 'pending')
                                   ->whereBetween('created_at', [$startDate, $endDate])
                                   ->sum('amount');

        return view('pages.withdrawal', compact(
            'withdrawals',
            'totalWithdrawals',
            'approvedWithdrawals',
            'pendingWithdrawals',
            'startDate',
            'endDate',
            'totalWinnings'
        ));
    }

public function store(Request $request)
{
    
    
    // Validate the withdrawal form input
    $request->validate([
        'withdraw_amount' => 'required|numeric|min:1000', // Minimum withdrawal amount
        'withdrawal_method' => 'required|string',
    ]);

    $user = auth()->user();

    // Get the total sum of earnings across all wallet entries
    $totalWinningAmount = $user->walletEntries()->sum('earnings');

    // Check if the withdrawal amount exceeds the total balance
    if ($request->withdraw_amount > $totalWinningAmount) {
        return redirect()->back()->withErrors(['withdraw_amount' => 'Insufficient funds. You cannot withdraw more than your wallet balance.']);
    }

    // Ensure the user maintains a minimum balance of ₦1000
    if ($totalWinningAmount - $request->withdraw_amount < 1000) {
        return redirect()->back()->withErrors(['withdraw_amount' => 'Insufficient balance. You must leave at least ₦1000 in your wallet.']);
    }

    // Deduct the requested amount from the wallet entries recursively
    $amountToDeduct = $request->withdraw_amount;
    $walletEntries = $user->walletEntries()->where('earnings', '>', 0)->get();

    foreach ($walletEntries as $wallet) {
        if ($amountToDeduct <= 0) break;

        if ($wallet->earnings >= $amountToDeduct) {
            $wallet->earnings -= $amountToDeduct;
            $amountToDeduct = 0;
        } else {
            $amountToDeduct -= $wallet->earnings;
            $wallet->earnings = 0;
        }
        $wallet->save();
    }

    // If the withdrawal request was successfully processed, create the withdrawal record
    try {
        $withdrawal = $user->withdrawals()->create([
            'amount' => $request->withdraw_amount,
            'method' => $request->withdrawal_method,
        ]);

        // Send the withdrawal request confirmation email
        Mail::to($user->email)->send(new WithdrawalRequestCreated($withdrawal));

        return redirect()->route('home')->with('success', 'Withdrawal request submitted successfully.');
    } catch (\Exception $e) {
        // If an error occurs during the withdrawal process, return an error message
        return redirect()->back()->withErrors(['error' => 'An error occurred while processing your withdrawal request. Please try again.']);
    }
}

    public function txnstatus(Request $request)
    {
        $user = auth()->user();

        // Default date range (last 30 days)
        $startDate = now()->subDays(30); // 30 days ago
        $endDate = now(); // today

        // If dates are provided in the request, use those
        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
        }

        // Fetch withdrawals with the applied date range filter
        $withdrawals = $user->withdrawals()
                            ->whereBetween('created_at', [$startDate, $endDate])
                            ->latest()
                            ->get();

        // Withdrawal summaries
        $totalWithdrawals = $user->withdrawals()
                                 ->whereBetween('created_at', [$startDate, $endDate])
                                 ->sum('amount');
        $approvedWithdrawals = $user->withdrawals()
                                    ->where('status', 'approved')
                                    ->whereBetween('created_at', [$startDate, $endDate])
                                    ->sum('amount');
        $pendingWithdrawals = $user->withdrawals()
                                   ->where('status', 'pending')
                                   ->whereBetween('created_at', [$startDate, $endDate])
                                   ->sum('amount');

        return view('pages.status', compact(
            'withdrawals',
            'totalWithdrawals',
            'approvedWithdrawals',
            'pendingWithdrawals',
            'startDate',
            'endDate'
        ));
    }
}
