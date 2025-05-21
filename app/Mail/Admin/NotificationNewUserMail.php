<?php

namespace App\Mail\Admin;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationNewUserMail extends Mailable
{
    use Queueable, SerializesModels;
    public $tries = 3;
    public $backoff = [10, 30, 60];

    public $email;
    public $password;
    public $name;
    public $lastname;

    /**
     * Create a new message instance.
     */
    public function __construct($email, $password,$name, $lastname)
    {
        $this->email = $email;
        $this->password = $password;
        $this->name = $name;
        $this->lastname = $lastname;
    }


    public function build()
    {
        return $this->subject('Bienvenidos '.config('app.name').' - Ingeso a plataforma🎉')
                    ->to($this->email)
                    ->view('emails.admin.notification-new-user',[
                        'email' => $this->email,
                        'password' => $this->password,
                        'name' => $this->name,
                        'lastname' => $this->lastname,
                    ]);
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
