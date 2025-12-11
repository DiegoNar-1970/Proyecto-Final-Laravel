<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentStatusNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $appointment;
    public $customSubject;
    public $customMessage;

    // Constructor: Recibimos los datos necesarios
    public function __construct(Appointment $appointment, $subject, $message)
    {
        $this->appointment = $appointment;
        $this->customSubject = $subject;
        $this->customMessage = $message;
    }

    // Definimos el asunto del correo
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->customSubject,
        );
    }

    // Definimos qué vista (HTML) se va a enviar
    public function content(): Content
    {
        return new Content(
            view: 'emails.appointment_status', // Crearemos esta vista en el paso 3
        );
    }
}