<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public $token;
    public $email;

    public function __construct($token, $email = null)
    {
        $this->token = $token;
        $this->email = $email;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $url = 'http://localhost:4200/reset-password?token=' . $this->token 
             . '&email=' . urlencode($notifiable->email);

        return (new MailMessage)
            ->subject('Recuperar Contraseña - Tu App')
            ->greeting('Hola ' . $notifiable->name . ',')
            ->line('Has solicitado restablecer tu contraseña.')
            ->action('Restablecer Contraseña', $url)
            ->line('Este enlace expira en 60 minutos.')
            ->line('Si no solicitaste esto, ignora este mensaje.')
            ->salutation('Saludos, Tu App');
    }
}
