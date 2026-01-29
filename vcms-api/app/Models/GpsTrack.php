<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GpsTrack extends Model
{
    use HasFactory;

    protected $fillable = [
        'enforcer_id',
        'latitude',
        'longitude',
        'accuracy',
        'device_id',
        'metadata',
        'tracked_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'accuracy' => 'decimal:2',
        'metadata' => 'array',
        'tracked_at' => 'datetime',
    ];

    public function enforcer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enforcer_id');
    }
}
