<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;

class NotificationController extends Controller
{
    public function notify(NotificationService $service)
    {
        $user = 'Juliana';
        $message = 'Sua compra foi confirmada!';
        return $service->sendNotification($user, $message);
    }
}
