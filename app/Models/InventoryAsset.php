<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryAsset extends Model
{
    use HasFactory;

    protected $fillable = ['room_id', 'item_name', 'condition', 'quantity', 'notes'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
