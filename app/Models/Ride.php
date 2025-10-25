<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ride extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'departure',
        'destination',
        'departure_lat',
        'departure_lng',
        'destination_lat',
        'destination_lng',
        'date',
        'time',
        'available_seats',
        'price',
        'description',
        'status'
    ];

    protected $casts = [
        'departure_lat' => 'decimal:8',
        'departure_lng' => 'decimal:8',
        'destination_lat' => 'decimal:8',
        'destination_lng' => 'decimal:8',
        'price' => 'decimal:2',
        'date' => 'date',
        'time' => 'datetime:H:i',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function passengers(): HasMany
    {
        return $this->hasMany(RidePassenger::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeAvailable($query)
    {
        return $query->where('available_seats', '>', 0);
    }

    public function scopeByDate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeByRoute($query, $departure, $destination)
    {
        return $query->where('departure', 'like', "%{$departure}%")
                    ->where('destination', 'like', "%{$destination}%");
    }

    public function scopeByPriceRange($query, $minPrice, $maxPrice)
    {
        return $query->whereBetween('price', [$minPrice, $maxPrice]);
    }

    public function getPassengersCountAttribute()
    {
        return $this->passengers()->where('status', 'confirmed')->count();
    }

    public function getRemainingSeatsAttribute()
    {
        return $this->available_seats - $this->passengers_count;
    }
}