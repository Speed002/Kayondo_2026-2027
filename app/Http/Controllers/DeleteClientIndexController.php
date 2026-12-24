<?php

namespace App\Http\Controllers;

use App\Models\Client;

class DeleteClientIndexController extends Controller
{
    public function __invoke(Client $client)
    {
        return inertia()->modal('Client/DeleteClient', [
            'client' => $client,
        ])->baseRoute('client.show', $client);
    }
}
