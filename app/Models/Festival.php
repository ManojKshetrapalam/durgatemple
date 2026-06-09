<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Festival extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'date',
        'temple_id',
        'image_path'
    ];

    protected $casts = [
        'date' => 'date'
    ];

    public function temple()
    {
        return $this->belongsTo(Temple::class);
    }
}
