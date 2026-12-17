<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Tenant extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'address',
        'phone_number',
        'status',
        'tenant_status',
        'room_id',
        'privacy_consent_at',
        'announcements_read_at',
        'guardian_name',
        'guardian_phone',
        'id_document_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function tenantStatuses()
    {
        return $this->hasMany(TenantStatus::class);
    }

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
