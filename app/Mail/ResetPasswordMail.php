<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $resetUrl;
    public string $name;

    public function __construct(string $resetUrl, string $name)
    {
        $this->resetUrl = $resetUrl;
        $this->name = $name;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[' . config('app.name', 'Laravel') . '] ' . __('mail.reset_password_subject'),
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: '
                <div style="font-family: sans-serif; padding: 20px; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #e4e4e7; border-radius: 12px; background-color: #fff;">
                    <h2 style="background: linear-gradient(to right, #f43f5e, #f59e0b); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 20px;">' . config('app.name', 'Laravel 13') . '</h2>
                    <p>' . __('mail.reset_password_greeting', ['name' => '<strong>' . htmlspecialchars($this->name) . '</strong>']) . '</p>
                    <p>' . __('mail.reset_password_reason') . '</p>
                    <p>' . __('mail.reset_password_instructions') . '</p>
                    <div style="margin: 30px 0; text-align: center;">
                        <a href="' . htmlspecialchars($this->resetUrl) . '" style="background: linear-gradient(to right, #f43f5e, #f59e0b); color: #fff; padding: 12px 28px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block; box-shadow: 0 4px 6px -1px rgba(244, 63, 94, 0.2), 0 2px 4px -2px rgba(245, 158, 11, 0.2);">' . __('mail.reset_password_button') . '</a>
                    </div>
                    <p>' . __('mail.reset_password_ignore') . '</p>
                    <hr style="border: none; border-top: 1px solid #f4f4f5; margin: 30px 0;">
                    <p style="font-size: 11px; color: #71717a; line-height: 1.5;">' . __('mail.reset_password_fallback') . ' <br>
                    <a href="' . htmlspecialchars($this->resetUrl) . '" style="color: #6366f1; word-break: break-all;">' . htmlspecialchars($this->resetUrl) . '</a></p>
                </div>
            ',
        );
    }
}
