<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'dqn',
        'user_id',
        'company_id',
        'status',
        'marka',
        'model',
        'year',
        'empty_weight',
        'license_file',
        'note',
    ];

    protected $casts = [
        'status' => 'boolean',
        'year' => 'integer',
        'empty_weight' => 'decimal:2',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
    public function actions()
    {
        return $this->hasMany(Action::class);
    }
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
