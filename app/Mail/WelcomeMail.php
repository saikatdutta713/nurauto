<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Models\User;   // <-- add this

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $password;
    public string $logoUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, $plainPassword = null)
    {
        $this->user = $user;
        $this->password = $plainPassword;

        // Build an absolute logo URL (ensure APP_URL in .env is correct)
        $this->logoUrl = config('app.url') . '/' . config('app.logo', 'img/logo.png');
    }

    public function build()
    {
        return $this->subject('Welcome TO '. config('app.name') .'! 🎉')->view('mails.welcome')->with([
                    'user' => $this->user,  // pass data properly
                    'password' => $this->password,
                    'logoUrl' => $this->logoUrl,
                ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome TO '. config('app.name') .'! 🎉'
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mails.welcome',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
