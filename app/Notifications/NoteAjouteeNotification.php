<?php

namespace App\Notifications;

use App\Models\Note;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NoteAjouteeNotification extends Notification
{
    use Queueable;

    protected Note $note;

    /**
     * Create a new notification instance.
     */
    public function __construct(Note $note)
    {
        $this->note = $note;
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
        $matiere = $this->note->matiere->nom;
        $valeur = $this->note->valeur;
        $type = $this->note->type;

        return (new MailMessage)
            ->subject('Nouvelle note ajoutée en ' . $matiere)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Une nouvelle note vient d\'être ajoutée dans ton espace élève.')
            ->line('Matière : ' . $matiere)
            ->line('Note obtenue : ' . $valeur . '/20 (' . ucfirst($type) . ')')
            ->line('Commentaire du professeur : ' . ($this->note->commentaire ?? 'Aucun commentaire.'))
            ->action('Consulter mes notes', url('/eleve/notes'))
            ->line('Continue tes efforts !')
            ->line('Cordialement,')
            ->line('L\'équipe enseignante.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'note_id' => $this->note->id,
            'matiere' => $this->note->matiere->nom,
            'valeur' => $this->note->valeur,
            'message' => 'Nouvelle note ajoutée en ' . $this->note->matiere->nom . ' : ' . $this->note->valeur . '/20'
        ];
    }
}
