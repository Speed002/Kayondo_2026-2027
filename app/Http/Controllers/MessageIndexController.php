<?php

namespace App\Http\Controllers;

class MessageIndexController extends Controller
{
    public function __invoke()
    {
        return inertia()->render('Message');
    }
}
