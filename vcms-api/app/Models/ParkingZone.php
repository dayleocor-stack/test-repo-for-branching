<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'radius',
        'capacity',
        'hourly_rate',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'hourly_rate' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function clampings()
    {
        return $this->hasMany(Clamping::class);
    }

    // Methods
    public function occupancyPercentage()
    {
        $occupied = $this->clampings()
            ->whereIn('status', ['pending', 'approved'])
            ->count();

        return $this->capacity > 0 ? ($occupied / $this->capacity) * 100 : 0;
    }

    public function isAvailable()
    {
        return $this->occupancyPercentage() < 100;
    }
}
