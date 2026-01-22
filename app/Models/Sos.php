<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sos extends Model
{
    use HasFactory;
    protected $table = 'sos';

    protected $fillable = [
        'car_id',
        'user_id',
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
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
