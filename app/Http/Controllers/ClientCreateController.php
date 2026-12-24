<?php

namespace App\Http\Controllers;

class ClientCreateController extends Controller
{
    public function index()
    {
        return inertia()->render('Client/Create');
    }
}
