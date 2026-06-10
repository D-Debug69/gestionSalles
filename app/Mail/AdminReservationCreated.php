<?php

namespace App\Mail;

use App\Models\ReservationSalles;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminReservationCreated extends Mailable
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
                    ->view('emails.admin_reservation_created');
    }
}
