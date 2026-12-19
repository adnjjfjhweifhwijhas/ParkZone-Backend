<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParkingPlace extends Model
{
    protected $fillable = [
        'parking_id',
        'place_number',
        'status',
    ];
    public function parking(): BelongsTo
    {
        return $this->belongsTo(Parking::class);
    }
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}