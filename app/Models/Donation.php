<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donation_number',
        'devotee_id',
        'temple_id',
        'amount',
        'payment_method',
        'transaction_id',
        'remarks'
    ];

    protected $casts = [
        'amount' => 'decimal:2'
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
