<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    
public function storecontact(Request $request)
{
    try {
        // Validate form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
           
        ]);

        // Save data to the database
        Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'message' => $validated['message'],
        ]);

        // Check if the request is an AJAX request
        if ($request->ajax()) {
            // Return a JSON response with a success message for AJAX
            return response()->json([
                'success' => 'Your message has been sent successfully!'
            ]);
        }

        // If it's not an AJAX request, redirect back with a session message
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
        
    } catch (\Exception $e) {
        // Handle unexpected errors
        if ($request->ajax()) {
            // Return a JSON response with an error message for AJAX
            return response()->json([
                'error' => 'An error occurred while sending your message. Please try again.'
            ], 500);
        }

        // If it's not an AJAX request, redirect back with an error session message
        return redirect()->back()->with('error', 'An error occurred while sending your message. Please try again.');
    }
}





public function contact()
{
   

    return view('contact');
}
}


