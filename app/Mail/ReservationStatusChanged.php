<?php

namespace App\Mail;

use App\Models\ReservationSalles;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public ReservationSalles $reservation;

    public function __construct(ReservationSalles $reservation)
    {
        $this->reservation = $reservation;
    }

    public function build()
    {
        return $this->subject('Mise à jour du statut de votre réservation')
                    ->view('emails.reservation_status_changed');
    }
}
