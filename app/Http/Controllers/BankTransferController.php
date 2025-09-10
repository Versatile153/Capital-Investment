<?php

namespace App\Http\Controllers;
use App\Models\Deposit;
use Illuminate\Http\Request;

class BankTransferController extends Controller
{
    public function show($depositId,$amount)
    {
         return view('pages.transfer', compact('depositId', 'amount'));
    return view('pages.transfer', ['depositId' => $depositId]);
    
}
public function uploadReceipt(Request $request)
{
    $request->validate([
        'receipt' => 'required|image|max:2048',
    ]);

    $deposit = Deposit::find($request->input('deposit_id'));

    // Check if deposit record exists
    if (!$deposit) {
        return redirect()->back()->with('error', 'Deposit record not found.');
    }

    // Store the receipt path
    $path = $request->file('receipt')->store('receipts', 'public');
    $deposit->receipt = $path;
    $deposit->status = 'pending'; // Set to pending for review
    $deposit->save();

    return redirect()->route('home')->with('success', 'Receipt uploaded successfully.');
}


}
