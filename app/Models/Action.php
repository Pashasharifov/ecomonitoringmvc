<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Action extends Model
{
    use HasFactory;
    protected $fillable = [
        'car_id',
        'start_datetime',
        'start_latitude',
        'start_longitude',
        'end_datetime',
        'end_latitude',
        'end_longitude',
        'current_latitude',
        'current_longitude',
        'ip_address',
        'user_agent',
    ];
    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'start_latitude' => 'decimal:8',
        'start_longitude' => 'decimal:8',
        'end_latitude' => 'decimal:8',
        'end_longitude' => 'decimal:8',
        'current_latitude' => 'decimal:8',
        'current_longitude' => 'decimal:8',
    ];
    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
