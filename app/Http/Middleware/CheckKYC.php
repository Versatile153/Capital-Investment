<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckKYC
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            $kycVerification = auth()->user()->kycVerification;

            // Case 1: The user has not submitted any KYC
            if (!$kycVerification) {
                session()->flash('error', 'You must submit your KYC to proceed with withdrawals.');
                return redirect()->route('kyc.create');
            }

            // Case 2: The KYC status is 'Pending'
            if ($kycVerification->status === 'Pending') {
                session()->flash('error', 'Your KYC is pending approval. You cannot proceed with withdrawals until approved.');
                return redirect()->route('kyc.create');
            }

            // Case 3: The KYC status is 'Rejected'
            if ($kycVerification->status === 'Rejected') {
                session()->flash('error', 'Your KYC was rejected. Please update your details and resubmit.');
                return redirect()->route('kyc.create');
            }
        }

        return $next($request);
    }
}

