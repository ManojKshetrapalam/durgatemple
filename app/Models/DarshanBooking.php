<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DarshanBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number',
        'devotee_id',
        'temple_id',
        'booking_date',
        'time_slot',
        'number_of_devotees',
        'status',
        'remarks'
    ];

    protected $casts = [
        'booking_date' => 'date'
    ];

    public function devotee()
    {
        return $this->belongsTo(User::class, 'devotee_id');
    }

    public function temple()
    {
        return $this->belongsTo(Temple::class);
    }
}
