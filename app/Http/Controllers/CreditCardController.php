<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Flutterwave\Flutterwave;
use Illuminate\Support\Facades\Http;
use App\Models\Payment;

class CreditCardController extends Controller
{
    
    
   
    /**
     * Display the credit card payment page.
     */
    public function show($depositId,$amount)
    {
         return view('payments.credit_card', compact('depositId', 'amount'));
        // Fetch deposit details using the deposit ID and pass to the view
        return view('payments.credit_card', ['depositId' => $depositId]);
    }







   public function usdceth($depositId,$amount)
    {
         return view('payments.usdceth', compact('depositId', 'amount'));
        
    }












    /**
     * Handle the credit card payment process.
     */
 public function pay(Request $request)
    {
    
        // Validate input
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000|max:50000',
            'currency' => 'required|string',
            'user_id' => 'required|integer',
            'payment_type' => 'required|string',
            'deposit_id' => 'required|string',
        ]);

        // Generate transaction reference
        $tx_ref = 'TX_' . uniqid();

        // Initialize payment
        $response = Http::withToken(env('FLUTTERWAVE_SECRET_KEY'))
            ->post(env('FLUTTERWAVE_BASE_URL') . '/payments', [
                'tx_ref' => $tx_ref,
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'redirect_url' => route('flutterwave.callback'),
                'payment_options' => $validated['payment_type'],
                'customer' => [
                    'email' => auth()->user()->email,
                    'phonenumber' => auth()->user()->phone,
                    'name' => auth()->user()->name,
                ],
            ]);

        if ($response->successful()) {
            // Redirect user to the payment link
            return redirect($response['data']['link']);
        }

        // Handle errors
        return back()->withErrors('Failed to initialize payment. Please try again.');
    }



public function callback(Request $request)
{
    $transactionID = $request->query('transaction_id');

    $response = Http::withToken(env('FLUTTERWAVE_SECRET_KEY'))
        ->get(env('FLUTTERWAVE_BASE_URL') . "/transactions/{$transactionID}/verify");

    if ($response['status'] === 'success') {
        // Extract necessary payment details
        $paymentData = $response['data'];
        
        // Save payment to the database
        Payment::create([
            'user_id' => auth()->user()->id,
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'amount' => $paymentData['amount'],
            'currency' => $paymentData['currency'],
            'transaction_id' => $paymentData['id'],
            'status' => 'successful',
        ]);

        // Redirect to home with success message
        return redirect()->route('home')->with('success', 'Payment successful!');
    }

    // Handle failed payment
    return back()->withErrors('Payment failed! Please try again.');
}

}
