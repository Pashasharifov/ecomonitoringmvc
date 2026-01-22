<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'utilizer_id',
        'car_id',
        'special_case',
        'special_case_date',
        'special_case_type',
        'special_case_note',
    ];
    protected $casts = [
        'special_case' => 'boolean',
        'special_case_date' => 'datetime',
    ];
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
    public function utilizer(): BelongsTo
    {
        return $this->belongsTo(Utilizer::class);
    }
    public function wasteTypes(): BelongsToMany
    {
        return $this->belongsToMany(WasteType::class, 'order_waste_type')
            ->withPivot('quantity', 'unit')
            ->withTimestamps();
    }
    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
