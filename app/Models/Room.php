<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'is_occupied',
        'has_pending_bills',
    ];

    public function tenant()
    {
        return $this->hasOne(Tenant::class);
    }

    public function pendingBills()
    {
        return $this->hasMany(PendingBill::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }
}
