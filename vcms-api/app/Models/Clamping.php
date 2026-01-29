<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clamping extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'zone_id',
        'plate_number',
        'violation_type',
        'status',
        'amount_due',
        'clamped_date',
        'released_date',
        'released_by',
        'notes',
    ];

    protected $casts = [
        'amount_due' => 'decimal:2',
        'clamped_date' => 'datetime',
        'released_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function zone()
    {
        return $this->belongsTo(ParkingZone::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Scopes
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeZone($query, $zoneId)
    {
        return $query->where('zone_id', $zoneId);
    }

    public function scopeUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isPaid()
    {
        return $this->status === 'paid';
    }

    public function isReleased()
    {
        return $this->status === 'released' || $this->status === 'paid';
    }
}
