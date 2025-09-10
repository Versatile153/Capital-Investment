<?php

namespace App\Mail;

use App\Models\Deposit;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DepositRewardNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $deposit;
    public $plainTextContent; // Plain text content for sharing
    public $whatsappLink;

    /**
     * Create a new message instance.
     *
     * @param Deposit $deposit
     */
    public function __construct(Deposit $deposit)
    {
        $this->deposit = $deposit;

        // Generate the plain text content
        $this->plainTextContent = $this->generatePlainTextContent();

        // Generate the WhatsApp share link with plain text content
        $this->whatsappLink = $this->generateWhatsappShareLink();
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('You Have Been Rewarded for Your Continued Support!')
                    ->view('emails.deposit_reward_notification')
                    ->with([
                        'whatsappLink' => $this->whatsappLink,
                    ]);
    }

    /**
     * Generate the plain text content (no HTML tags).
     *
     * @return string
     */
    protected function generatePlainTextContent()
    {
        // Construct the plain text content, including only the essential information
        $text = "Hello " . ucwords($this->deposit->user->name) . ",\n\n";
        $text .= "As a token of appreciation for your continuous support, we are rewarding you with a deposit of ";
        $text .= "N" . number_format($this->deposit->amount, 2) . ".\n\n";
        $text .= "Your deposit has been successfully added with the status of approved. Keep up the great work!\n\n";
        $text .= "Thank you for being a valuable part of our community!";
        
        return $text;
    }

    /**
     * Generate the WhatsApp share link with plain text content.
     *
     * @return string
     */
    protected function generateWhatsappShareLink()
    {
        // URL encode the plain text content for sharing
        $encodedContent = urlencode($this->plainTextContent);

        return "https://wa.me/?text={$encodedContent}";
    }
}
