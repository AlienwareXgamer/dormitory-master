<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveContract extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'date_vacancy',
        'file',
        'is_approved',
    ];
}
