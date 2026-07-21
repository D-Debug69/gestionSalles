<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservationSalleDate extends Model
{
    protected $fillable = [
        'reservation_salle_id',
        'reservation_date',
        'start_time',
        'end_time',
        'prix',
    ];

    protected $casts = [
        'reservation_date' => 'date',
    ];

    public function reservation()
    {
        return $this->belongsTo(ReservationSalles::class, 'reservation_salle_id');
    }
}
