<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'level',
        'phone',
        'email',
        'vehicle_type',
        'plate_number',
        'address',
        'registered_at',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'registered_at' => 'date',
        'is_active' => 'boolean',
        'level' => 'integer',
    ];
}
