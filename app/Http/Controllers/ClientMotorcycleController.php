<?php

namespace App\Http\Controllers;

use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Models\Motor;

class ClientMotorcycleController extends Controller
{
    public function __invoke(Client $client, Motor $motor)
    {
        // The motor must belong to the client in the URL
        abort_unless($motor->client_id === $client->id, 404);

        $client->load(['motor', 'files']);
        $key = $motor->common_set_key;

        return inertia()->render('Client/ClientMotor', [
            'client'       => ClientResource::make($client),
            'single_motor' => $motor,
            'loan'         => $client->loan()->where('common_set_key', $key)->get(),
            'referee'      => $client->referee()->where('common_set_key', $key)->get(),
            'files'        => $client->files,
        ]);
    }
}
