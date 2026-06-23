<?php

namespace App\Notifications;

use App\Models\Tracking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TrackingStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        public Tracking $tracking,
        public string $oldStatus,
    ) {}

    public function via(object $notifiable): array
    {
        return ["database", "mail"];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Status alterado: " . $this->tracking->tracking_code)
            ->greeting("Olá, " . $notifiable->name . "!")
            ->line("O status da encomenda **" . $this->tracking->tracking_code . "** foi alterado.")
            ->line("De: *" . $this->oldStatus . "* \u{2192} Para: *" . $this->tracking->status . "*")
            ->line("Transportadora: " . $this->tracking->carrier)
            ->action("Ver detalhes", url("/rastreamento?code=" . $this->tracking->tracking_code));
    }

    public function toArray(object $notifiable): array
    {
        return [
            "tracking_code" => $this->tracking->tracking_code,
            "carrier" => $this->tracking->carrier,
            "old_status" => $this->oldStatus,
            "new_status" => $this->tracking->status,
            "message" => "Status de " . $this->tracking->tracking_code . " alterado de " . $this->oldStatus . " para " . $this->tracking->status,
        ];
    }
}