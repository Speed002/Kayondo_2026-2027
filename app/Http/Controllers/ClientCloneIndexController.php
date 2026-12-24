<?php

namespace App\Http\Controllers;

use App\Http\Resources\ClientResource;
use App\Models\Client;

class ClientCloneIndexController extends Controller
{
    public function __invoke(Client $client)
    {
        $client->load('motor');

        return inertia()->modal('Client/Clone', [
            'client' => ClientResource::make($client),
        ])->baseRoute('client.show', $client);
    }
}
