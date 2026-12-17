<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'tenant_id',
        'room_id',
        'billing_period',
        'base_rent_centavos',
        'elec_prev_reading',
        'elec_curr_reading',
        'elec_rate_centavos',
        'electricity_centavos',
        'water_prev_reading',
        'water_curr_reading',
        'water_rate_centavos',
        'water_centavos',
        'drinking_water_centavos',
        'internet_fee_centavos',
        'internet_exempted',
        'maintenance_fee_centavos',
        'late_fee_centavos',
        'total_centavos',
        'paid_centavos',
        'due_date',
        'status',
        'finalized_at',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function paymentProofs()
    {
        return $this->hasMany(PaymentProof::class);
    }

    public function getBalanceCentavosAttribute(): int
    {
        return max(0, (int) $this->total_centavos - (int) $this->paid_centavos);
    }
}
