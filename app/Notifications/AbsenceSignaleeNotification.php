<?php

namespace App\Notifications;

use App\Models\Absence;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AbsenceSignaleeNotification extends Notification
{
    use Queueable;

    protected Absence $absence;

    /**
     * Create a new notification instance.
     */
    public function __construct(Absence $absence)
    {
        $this->absence = $absence;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $eleveName = $this->absence->eleve->user->name;
        $date = $this->absence->date_absence->format('d/m/Y');
        $debut = $this->absence->heure_debut;
        $fin = $this->absence->heure_fin;

        return (new MailMessage)
            ->subject('Absence signalée - ' . $eleveName)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Nous vous informons que votre enfant, ' . $eleveName . ', a été signalé absent le ' . $date . ' de ' . $debut . ' à ' . $fin . '.')
            ->line('Motif indiqué : ' . ($this->absence->motif ?? 'Non spécifié'))
            ->line('Merci de contacter l\'établissement pour régulariser cette situation ou justifier cette absence.')
            ->action('Se connecter au portail', url('/login'))
            ->line('Cordialement,')
            ->line('L\'administration scolaire.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'absence_id' => $this->absence->id,
            'eleve_name' => $this->absence->eleve->user->name,
            'date_absence' => $this->absence->date_absence->format('Y-m-d'),
            'message' => 'Absence signalée pour ' . $this->absence->eleve->user->name . ' le ' . $this->absence->date_absence->format('d/m/Y')
        ];
    }
}
