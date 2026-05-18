<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; // implement to queue
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ResetPasswordMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $url;
    public $user;
    public $token;

    /**
     * Create a new message instance.
     */
    public function __construct(string $token, $user)
    {
        $this->token = $token;
        $this->user  = $user;

        // build URL (named route `password.reset` must exist in your app)
        $this->url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $this->user->getEmailForPasswordReset(),
        ], false));
    }

    /**
     * Build the message.
     */
    public function build()
    {
        Log::info('ResetPasswordMail::build() called', [
            'to' => $this->user->email,
            'url' => $this->url,
        ]);
        
        return $this->subject('Reset your password at ' . config('app.name'))
            ->view('mails.reset-password')   // Blade view (create next)
            ->with([
                'url' => $this->url,
                'user' => $this->user,
                'token' => $this->token,
            ]);
    }
}