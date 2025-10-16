<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommandeStatusUpdated extends Notification
{
    use Queueable;


    public $commande;
    public $nouveauStatut;

    /**
     * Créer une nouvelle notification.
     */
    public function __construct($commande, $nouveauStatut)
    {
        $this->commande = $commande;
        $this->nouveauStatut = $nouveauStatut;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    /**
     * Construire le message email.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Mise à jour du statut de votre commande')
            ->greeting('Bonjour ' . ($notifiable->nom ?? $notifiable->email) . ',')
            ->line("Le statut de votre commande #{$this->commande->id} a été mis à jour en : {$this->nouveauStatut}.")
            ->line('Détails :')
            ->line("Produit : {$this->commande->produit->nom}")
            ->line("Adresse : {$this->commande->adresse_livraison}")
            ->action('Voir les détails', url('/api/commande/' . $this->commande->id))
            ->line('Merci d\'utiliser notre service !');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
