<?php

namespace App\Http\Controllers;

use App\Http\Resources\ClientResource;
use App\Models\Client;

class ClientShowController extends Controller
{
    public function __invoke(Client $client)
    {
        $client->load(['motor', 'files']);

        return inertia()->render('Client/Client', [
            'client' => ClientResource::make($client),
            'files'  => $client->files,
        ]);
    }
}
