<?php

namespace App\Http\Controllers;

use App\Models\Motor;

class DeleteClientDocumentIndexController extends Controller
{
    public function __invoke(Motor $motor)
    {
        return inertia()->modal('Client/DeleteClone', [
            'motor' => $motor,
        ])->baseRoute('client.show', $motor->client_id);
    }
}
