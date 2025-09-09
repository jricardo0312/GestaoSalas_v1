<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    public $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Confirmação de Reserva')
            ->greeting('Olá ' . $notifiable->name . '!')
            ->line('Sua reserva foi confirmada com sucesso.')
            ->line('**Detalhes da reserva:**')
            ->line('- Espaço: ' . $this->reservation->room->name)
            ->line('- Data: ' . $this->reservation->date->format('d/m/Y'))
            ->line('- Horário: ' . $this->reservation->start_time . ' às ' . $this->reservation->end_time)
            ->line('- Valor total: R$ ' . number_format($this->reservation->total_price, 2, ',', '.'))
            ->action('Ver Minhas Reservas', url('/reservations'))
            ->line('Obrigado por utilizar nosso sistema!');
    }
}
