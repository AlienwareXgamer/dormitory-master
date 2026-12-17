<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id', 'visitor_name', 'purpose', 'id_presented', 'time_in', 'time_out'];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
