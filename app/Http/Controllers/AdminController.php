<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Deposit;
use App\Models\Wallet;
use App\Models\Contact;
use App\Models\Subscription;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
   use App\Mail\DepositApproved;
    use App\Mail\PendingDepositEmail;
     use App\Mail\ContactMail;
      use App\Mail\SubMail;
   
use Illuminate\Support\Facades\Mail;
    // Approve a withdrawal
 use App\Mail\WithdrawalApproved;
   // Add money to user's deposit
   use App\Mail\DepositRewardNotification;
   use Illuminate\Support\Facades\Log;


   use App\Mail\CustomEmail;




class AdminController extends Controller
{
    // Fetch all users with related data
   public function index()
{
    // Fetch users with related data
    $users = User::with(['profile', 'deposits', 'walletEntries', 'withdrawals'])->get();

    // Sum up pending and approved deposits
    $totalPendingDeposits = Deposit::where('status', 'pending')->sum('amount');
    $totalApprovedDeposits = Deposit::where('status', 'approved')->sum('amount');

    // Sum up pending and approved withdrawals
    $totalPendingWithdrawals = Withdrawal::where('status', 'pending')->sum('amount');
    $totalApprovedWithdrawals = Withdrawal::where('status', 'approved')->sum('amount');

    // Total wallet balance
    $totalWallets = Wallet::sum('winning_amount');

    return view('pages.admin', compact(
        'users',
        'totalPendingDeposits',
        'totalApprovedDeposits',
        'totalPendingWithdrawals',
        'totalApprovedWithdrawals',
        'totalWallets'
    ));
}


    // Delete a user
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        // Cascade delete related data if necessary
        $user->profile()->delete();
        $user->deposits()->delete();
        $user->withdrawals()->delete();
        $user->walletEntries()->delete();
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    // Approve a deposit
 

public function approveDeposit($depositId)
{
    $deposit = Deposit::findOrFail($depositId);

    // Update the deposit status to approved
    $deposit->status = 'approved';
    $deposit->save();

    // Send the approval email to the user
    Mail::to($deposit->user->email)->send(new DepositApproved($deposit));

    return back()->with('success', 'Deposit approved successfully.');
}


    // Unapprove a deposit
    public function unapprove($depositId)
    {
        $deposit = Deposit::findOrFail($depositId);
        $deposit->status = 'pending';
        $deposit->save();

        return back()->with('success', 'Deposit unapproved successfully.');
    }


public function approveWithdrawal($withdrawalId)
{
    // Find the withdrawal record by ID
    $withdrawal = Withdrawal::findOrFail($withdrawalId);

    // Update the status to 'approved'
    $withdrawal->status = 'approved';
    $withdrawal->save();

    // Send the approval email to the user
    Mail::to($withdrawal->user->email)->send(new WithdrawalApproved($withdrawal));

    // Return success message
    return back()->with('success', 'Withdrawal approved successfully and mail sent');
}


    // Unapprove a withdrawal
    public function unapproveWithdrawal($withdrawalId)
    {
        $withdrawal = Withdrawal::findOrFail($withdrawalId);
        $withdrawal->status = 'pending';
        $withdrawal->save();

        return back()->with('success', 'Withdrawal unapproved successfully.');
    }

  


public function addMoney(Request $request, $userId)
{
    // Validate the form input
    $request->validate([
        'amount' => 'required|numeric|min:1',
    ]);

    try {
        // Find the user by ID
        $user = User::findOrFail($userId);

        // Create the deposit record with the status 'approved'
       $deposit = $user->deposits()->create([
    'amount' => $request->amount,
    'status' => 'pending', // Initially set status as pending
    'payment_method' => 'bank_transfer', // Set payment method to Bank Transfer
]);
$deposit->update(['status' => 'approved']);
        // Generate WhatsApp Share Link
        $whatsappMessage = urlencode("You received a deposit of {$deposit->amount} via {$deposit->payment_method}. Status: {$deposit->status}");
        $whatsappLink = "https://wa.me/?text=" . $whatsappMessage;

        // Send the reward email to the user with the WhatsApp link
        Mail::to($user->email)->send(new DepositRewardNotification($deposit, $whatsappLink));

        // Return success message
        return back()->with('success', 'Money added to user deposit successfully and email sent!');
    } catch (\Exception $e) {
        // Log the error
        Log::error("Error adding money to user {$userId}: " . $e->getMessage());

        // Return failure message
        return back()->with('error', 'Something went wrong. Please try again.');
    }
}

public function deactivate($id)
{
    $user = User::find($id);
    if ($user) {
        $user->is_active = false;
        $user->save();

        return redirect()->back()->with('success', 'User account deactivated successfully.');
    }

    return redirect()->back()->with('error', 'User not found.');
}

public function activate($id)
{
    $user = User::find($id);
    if ($user) {
        $user->is_active = true;
        $user->save();

        return redirect()->back()->with('success', 'User account activated successfully.');
    }

    return redirect()->back()->with('error', 'User not found.');
}

public function users(Request $request)
{
 $search = $request->get('search');

        // If there's a search term, filter users by email
        if ($search) {
            $users = User::where('email', 'like', '%' . $search . '%')->get();
        } else {
            // If no search term, retrieve all users
            $users = User::all();
        }

        return view('pages.users', compact('users'));
}


public function sendCustomEmail(Request $request)
    {
        // Get all users
        $users = User::all();

        // Get custom subject and body content from the request
        $subject = $request->input('subject');
        $body = $request->input('body');

        // Loop through each user and send an email
        foreach ($users as $user) {
            Mail::to($user->email)->send(new CustomEmail($subject, $body));
        }

        return back()->with('success', 'Emails have been sent successfully!');
    }
    
    
    
    
    public function sendContact(Request $request)
    {
        // Get all users
        $users = Contact::all();

        // Get custom subject and body content from the request
        $subject = $request->input('subject');
        $body = $request->input('body');

        // Loop through each user and send an email
        foreach ($users as $user) {
            Mail::to($user->email)->send(new CustomEmail($subject, $body));
        }

        return back()->with('success', 'Emails have been sent successfully!');
    }
    
    
    public function sendsub(Request $request)
    {
        // Get all users
        $users = Subscription::all();

        // Get custom subject and body content from the request
        $subject = $request->input('subject');
        $body = $request->input('body');

        // Loop through each user and send an email
        foreach ($users as $user) {
            Mail::to($user->email)->send(new CustomEmail($subject, $body));
        }

        return back()->with('success', 'Emails have been sent successfully!');
    }
    
    
    
    
    
    
    
    
    
    
    
    public function sendemail()
{
    $contacts = Contact::all();
    return view('pages.useremails', ['contacts' => $contacts]);
}

    public function sendCustomEmailToPendingDeposits(Request $request)
{
    // Get the custom subject and body content from the request
    $subject = $request->input('subject');
    $body = $request->input('body');

    // Query for users who have pending deposits
    $usersWithPendingDeposits = User::whereHas('deposits', function ($query) {
        $query->where('status', 'pending'); // Assuming 'pending' is the status for pending deposits
    })->get();

    // Loop through each user with pending deposits and send an email
    foreach ($usersWithPendingDeposits as $user) {
        // Send the email with the customized content
        Mail::to($user->email)->send(new PendingDepositEmail($subject, $body, $user->name));
    }

    return back()->with('success', 'Emails have been sent to users with pending deposits.');
}

}

