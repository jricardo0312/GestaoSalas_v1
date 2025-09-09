<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'capacity',
        'resources',
        'price_per_hour',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_per_hour' => 'decimal:2',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function availableTimeSlots($date)
    {
        // Implementar lógica para verificar horários disponíveis
        $bookedSlots = $this->reservations()
            ->where('date', $date)
            ->where('status', 'confirmed')
            ->get()
            ->map(function ($reservation) {
                return [
                    'start' => $reservation->start_time,
                    'end' => $reservation->end_time,
                ];
            });

        // Gerar todos os horários possíveis (das 8h às 20h, por exemplo)
        $allSlots = [];
        $start = strtotime('08:00');
        $end = strtotime('20:00');

        for ($time = $start; $time <= $end; $time = strtotime('+1 hour', $time)) {
            $allSlots[] = date('H:i', $time);
        }

        // Filtrar horários já reservados
        return array_filter($allSlots, function ($slot) use ($bookedSlots) {
            foreach ($bookedSlots as $booked) {
                if ($slot >= $booked['start'] && $slot < $booked['end']) {
                    return false;
                }
            }
            return true;
        });
    }
}
