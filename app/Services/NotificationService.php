<?php

namespace App\Services;

class NotificationService
{
    public function sendNotification($user, $message)
    {
        return "Notificação enviada para {$user}: {$message}";
    }
}
