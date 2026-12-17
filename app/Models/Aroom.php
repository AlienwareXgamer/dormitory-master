<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'is_archived',
    ];

    public function archive()
    {
        return $this->hasOne(Archive::class);
    }
}
