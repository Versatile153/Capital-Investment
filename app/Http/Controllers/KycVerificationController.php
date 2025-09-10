<?php

namespace App\Http\Controllers;

use App\Models\KycVerification;
use Illuminate\Http\Request;

class KycVerificationController extends Controller
{
    public function create()
    {
        return view('kyc');
    }
public function store(Request $request)
{
    // Check if the user has already submitted a KYC
    if (auth()->user()->kycVerification) {
        return redirect()->back()->with('error', 'You have already submitted your KYC. Please wait for verification.');
    }

    // Validate the KYC submission form data
    $request->validate([
        'full_name' => 'required|string',
        'dob' => 'required|date',
        'address' => 'required|string',
        'id_proof' => 'required|file|mimes:jpg,png,pdf|max:2048',
        'address_proof' => 'required|file|mimes:jpg,png,pdf|max:2048',
    ]);

    // Store the uploaded files
    $idProofPath = $request->file('id_proof')->store('kyc/id_proofs', 'public');
    $addressProofPath = $request->file('address_proof')->store('kyc/address_proofs', 'public');

    // Create the KYC verification record
    KycVerification::create([
        'user_id' => auth()->id(),
        'full_name' => $request->full_name,
        'dob' => $request->dob,
        'address' => $request->address,
        'id_proof_path' => $idProofPath,
        'address_proof_path' => $addressProofPath,
        'status' => 'Pending', // Set the initial status to 'Pending'
    ]);

    // Redirect back with a success message
    return redirect()->back()->with('success', 'KYC submitted successfully. Verification is pending.');
}

    public function index()
    {
        $kycs = KycVerification::all();
        return view('kycheck', compact('kycs'));
    }

    public function update(Request $request, KycVerification $kycVerification)
    {
        $kycVerification->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'KYC status updated successfully.');
    }
}
