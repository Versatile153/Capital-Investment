<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
   use App\Mail\DepositRewardNotification;
      use Illuminate\Support\Facades\Log;
      use App\Mail\CustomMessageMail;


class UserController extends Controller
{
    // Display the list of all users
    public function index(Request $request)
{
    // Start with the base query
    $query = User::query();

    // Filter by email if the 'email' parameter is provided
    if ($request->has('email') && $request->email) {
        $query->where('email', 'like', '%' . $request->email . '%');
    }

    // Filter by date if the 'date' parameter is provided
    if ($request->has('date') && $request->date) {
        $query->whereDate('created_at', $request->date);
    }

    // Fetch the filtered users
    $users = $query->get();

    return view('users.index', compact('users'));
}


    // Display detailed information about a specific user
    public function show($id)
    {
        $user = User::with(['deposits', 'withdrawals', 'profile', 'walletEntries', 'payments'])->findOrFail($id);
        return view('users.show', compact('user'));
    }

    // Add money to a user's wallet
   public function addMoney(Request $request, $id)
{
    // Validate the form input
    $request->validate([
        'amount' => 'required|numeric|min:1',
    ]);

    try {
        // Find the user by ID
        $user = User::findOrFail($id);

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
        Log::error("Error adding money to user {$id}: " . $e->getMessage());

        // Return failure message
        return back()->with('error', 'Something went wrong. Please try again.');
    }
}


    // Remove money from a user's wallet
    public function removeMoney(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $user = User::findOrFail($id);

        if ($user->wallet->balance < $request->amount) {
            return response()->json(['message' => 'Insufficient balance.'], 400);
        }

        $user->wallet->balance -= $request->amount;
        $user->wallet->save();

        return response()->json(['message' => 'Money removed successfully.'], 200);
    }

    // Send an email to the user
 public function sendMail(Request $request, $id)
{
    $user = User::findOrFail($id);

    // Validate the message input
    $request->validate([
        'subject' => 'required|string|max:255',  // Validation for subject
        'body' => 'required|string|max:5000',  // Validation for body content
    ]);

    // Get the subject and body content from the request
    $subject = $request->input('subject');
    $body = $request->input('body');

    try {
        // Send the email with the custom subject and body
        Mail::to($user->email)->send(new CustomMessageMail($subject, $body));

        return back()->with('success', 'Email sent successfully.');
    } catch (\Exception $e) {
        // Handle errors
        return back()->with('error', 'Something went wrong. Please try again.');
    }
}

    // Approve a transaction
    public function approveTransaction(Request $request, $id)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
        ]);

        $transaction = Transaction::findOrFail($request->transaction_id);
        $transaction->status = 'approved';
        $transaction->save();

        return response()->json(['message' => 'Transaction approved successfully.'], 200);
    }
}

