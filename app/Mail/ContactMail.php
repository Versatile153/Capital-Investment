<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Contactmail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectContent;
    public $bodyContent;

    /**
     * Create a new message instance.
     *
     * @param string $subjectContent
     * @param string $bodyContent
     */
    public function __construct($subjectContent, $bodyContent)
    {
        $this->subjectContent = $subjectContent;
        $this->bodyContent = $bodyContent;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.contact')
            ->subject($this->subjectContent)  // Set subject dynamically
            ->with(['bodyContent' => $this->bodyContent]);  // Pass content to view
    }
}
