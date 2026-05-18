<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;


class LeadConversionFinancierMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public array $metas;
    public string $logoUrl;
    public $documents;   // human readable yes/no list
    // public $attachments; // array of ['path'=>..., 'as'=>...]

    /**
     * Create a new message instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
        $this->metas = $user->metas()->pluck('meta_value','meta_key')->toArray();
        $this->documents = [
            'Voters_Birth_Certificate' => 'Voter / Birth Certificate',
            'aadhar_card'              => 'Aadhar Card',
            'pan_card'                 => 'PAN Card',
            'bank_details'             => 'Bank Details',
            'invoice'                  => 'Invoice',
            'challan'                   => 'Challan',
            'nominee_document' => 'Nominee Document',
        ];

        // full logo url
        $this->logoUrl = rtrim(config('app.url'), '/') . '/img/logo.png';
    }

    public function build()
    {
        $mail = $this->subject('Lead Converted to Customer - ' . config('app.name'))
                    ->view('emails.lead-conversion')
                    ->with([
                        'user' => $this->user,
                        'metas' => $this->metas,
                        'logoUrl' => $this->logoUrl,
                        'documents'=> $this->documents,
                    ]);

        foreach ($this->documents as $key => $value) {
            if (!empty($this->metas[$key])) {
                $filePath = public_path('storage/' . $this->metas[$key]);
                if (file_exists($filePath)) {
                    $mail->attach($filePath);
                }
            }
        }

        return $mail;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Lead Converted to Customer - ' . config('app.name'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mails.lead_conversion_financier',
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
