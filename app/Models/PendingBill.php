<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendingBill extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'tenant_name',
        'electricity',
        'water',
        'rent',
        'total_amount',
        'due_date',
        'status',
        'notes',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
