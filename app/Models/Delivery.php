<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Delivery extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'utilizer_id',
        'status',
        'special_case',
        'special_case_date',
        'special_case_type',
        'special_case_note',
        'collected_at',
        'delivered_at',
    ];
    protected $casts = [
        'special_case' => 'boolean',
        'collected_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];
    public function utilizer(): BelongsTo
    {
        return $this->belongsTo(Utilizer::class);
    }
    public function wasteTypes(): BelongsToMany
    {
        return $this->belongsToMany(WasteType::class, 'delivery_waste_type')
            ->withPivot('quantity', 'unit')
            ->withTimestamps();
    }
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
