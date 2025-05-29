<?php

namespace App\Notifications;

use App\Models\Reservation;          // ⬅️ importa el modelo
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservaConfirmadaNotification extends Notification
{
    use Queueable;

    /** @var \App\Models\Reservation */
    public Reservation $reservation;   // ⬅️ propiedad para usar en el e-mail

    /* ---------- constructor ---------- */
    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    /* ---------- canales ---------- */
    public function via($notifiable): array
    {
        return ['mail'];               // añade 'database' si también quieres guardarla
    }

    /* ---------- contenido del e-mail ---------- */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reserva confirmada')
            ->greeting('¡Hola '.$notifiable->name.'!')
            ->line('Tu reserva Nº '.$this->reservation->id.' ha quedado registrada.')
            ->line('Fecha: '.$this->reservation->date.' — Hora: '.$this->reservation->time)
            ->action('Ver mis reservas', url('/dashboard'))
            ->line('¡Gracias por confiar en nosotros!');
    }

    /* ---------- (opcional) representación en BD ---------- */
    /***

    public function toArray($notifiable): array
    {
        return [
            'reservation_id' => $this->reservation->id,
            'date'           => $this->reservation->date,
            'time'           => $this->reservation->time,
        ];
    }
}***/
}
