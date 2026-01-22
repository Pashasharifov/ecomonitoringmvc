<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class WasteType extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'status',
    ];
    protected $casts = [
        'status' => 'boolean',
    ];
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_waste_type')
            ->withPivot('quantity', 'unit')
            ->withTimestamps();
    }
    public function deliveries(): BelongsToMany
    {
        return $this->belongsToMany(Delivery::class, 'delivery_waste_type')
            ->withPivot('quantity', 'unit')
            ->withTimestamps();
    }
}
