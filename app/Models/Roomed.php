<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roomed extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'is_reserved',
    ];

    public function reservation()
    {
        return $this->hasOne(Reservation::class);
    }
}
