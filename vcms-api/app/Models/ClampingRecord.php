<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClampingRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'enforcer_id',
        'license_plate',
        'vehicle_brand',
        'vehicle_model',
        'vehicle_color',
        'description',
        'status',
        'violation_type',
        'latitude',
        'longitude',
        'zone_id',
        'ticket_number',
        'photo',
        'clamped_at',
        'released_at',
        'release_reason',
        'released_by',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'clamped_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function enforcer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enforcer_id');
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(ParkingZone::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function releasedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'released_by');
    }

    public function generateTicketNumber(): string
    {
        return 'TKT-' . date('Ymd') . '-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }
}
