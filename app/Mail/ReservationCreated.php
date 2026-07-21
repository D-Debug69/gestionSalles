<?php

namespace App\Mail;

use App\Models\ReservationSalles;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationCreated extends Mailable
{
    use Queueable, SerializesModels;

    public ReservationSalles $reservation;

    public function __construct(ReservationSalles $reservation)
    {
        $this->reservation = $reservation;
    }

    public function build()
    {
        return $this->subject('Nouvelle réservation enregistrée')
                    ->view('emails.reservation_created');
    }
}
