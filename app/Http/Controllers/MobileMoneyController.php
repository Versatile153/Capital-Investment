<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MobileMoneyController extends Controller
{
    /**
     * Display the mobile money payment page.
     */
    public function show($depositId,$amount)
    {
         return view('payments.mobile_money', compact('depositId', 'amount'));
        // Fetch deposit details using the deposit ID and pass to the view
        return view('payments.mobile_money', ['depositId' => $depositId]);
    }

    /**
     * Handle the mobile money payment process.
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|numeric',
            'amount' => 'required|numeric',
        ]);

        // Payment processing logic here
        // ...

        return redirect()->route('home')->with('success', 'Mobile money payment successful.');
    }
}
