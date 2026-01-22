<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Utilizer extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'contact_full_name',
        'contact_position',
        'contact_phone',
        'contact_email',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];
    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
