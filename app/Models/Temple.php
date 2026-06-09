<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Temple extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'location',
        'opening_time',
        'closing_time',
        'image_path',
        'theme_tint'
    ];

    public function festivals()
    {
        return $this->hasMany(Festival::class);
    }

    public function bookings()
    {
        return $this->hasMany(DarshanBooking::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
}
