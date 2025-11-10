<?php

namespace App\Services;

class GreetingService
{
    public function greet($name)
    {
        $hour = date('H');

        if ($hour < 12) {
            $greeting = 'Bom dia';
        } elseif ($hour < 18) {
            $greeting = 'Boa tarde';
        } else {
            $greeting = 'Boa noite';
        }

        return "$greeting, $name!";
    }
}