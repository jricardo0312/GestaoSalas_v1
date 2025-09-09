<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'user_id',
        'date',
        'start_time',
        'end_time',
        'total_price',
        'status',
        'purpose',
    ];

    protected $casts = [
        'date' => 'date',
        'total_price' => 'decimal:2',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function calculatePrice()
    {
        $start = strtotime($this->start_time);
        $end = strtotime($this->end_time);
        $hours = ($end - $start) / 3600;

        return $hours * $this->room->price_per_hour;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reservation) {
            $reservation->total_price = $reservation->calculatePrice();
        });

        static::updating(function ($reservation) {
            $reservation->total_price = $reservation->calculatePrice();
        });
    }
}
