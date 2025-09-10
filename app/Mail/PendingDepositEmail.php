<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PendingDepositEmail extends Mailable
{
    use SerializesModels;

    public $subjectContent;
    public $bodyContent;
    public $userName;

    /**
     * Create a new message instance.
     *
     * @param string $subject
     * @param string $body
     * @param string $userName
     */
    public function __construct($subjectContent, $bodyContent, $userName)
    {
        $this->subjectContent = $subjectContent;
        $this->bodyContent = $bodyContent;
        $this->userName = $userName;
    }

    /**
     * Build the message.
     *
     * @return \Illuminate\Mail\Mailable
     */
    public function build()
    {
        return $this->view('emails.pending-deposit')
                    ->subject($this->subjectContent)
                    ->with([
                        'subjectContent' => $this->subjectContent,
                        'bodyContent' => $this->bodyContent,
                        'userName' => $this->userName,
                    ]);
    }
}

