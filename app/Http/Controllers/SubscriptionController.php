<?php

// app/Http/Controllers/SubscriptionController.php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
  public function store(Request $request)
{
    // Validate the email format
    $request->validate([
        'email' => 'required|email',
    ]);

    // Check if the email already exists in the database
    $existingSubscriber = Subscription::where('email', $request->email)->first();

    if ($existingSubscriber) {
        // Return a response with an error message
        return response()->json(['error' => 'This email is already subscribed.']);
    }

    // If email does not exist, proceed to save the email
    Subscription::create([
        'email' => $request->email,
    ]);

    // Return a success response with the message
    return response()->json(['success' => 'You have successfully subscribed for updates.']);
}

}
