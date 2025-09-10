<?php
namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReferralBonusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $referredUser;

    public function __construct(User $user, User $referredUser)
    {
        $this->user = $user;
        $this->referredUser = $referredUser;
    }

    public function build()
    {
        return $this->subject('Congratulations! You’ve Earned a Referral Bonus')
                    ->view('emails.referral_bonus')
                    ->with([
                        'user' => $this->user,
                        'referredUser' => $this->referredUser,
                        'bonusAmount' => 500,
                    ]);
    }
}
