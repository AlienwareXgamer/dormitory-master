<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'date',
        'electricity',
        'water',
        'rent',
        'mode_of_payment',
        'total_amount',
        'amount_paid',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
