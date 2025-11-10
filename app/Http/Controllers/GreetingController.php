<?php

namespace App\Http\Controllers;

use App\Services\GreetingService;

class GreetingController extends Controller
{
    public function greet(GreetingService $service)
    {
        $name = 'Juliana';
        return $service->greet($name);
    }
}
