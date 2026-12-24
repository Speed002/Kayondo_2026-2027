<?php

namespace App\Http\Controllers;

use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\Request;

class SearchClientIndexController extends Controller
{
    public function __invoke(Request $request)
    {
        $clients = [];

        if ($request->filled('search')) {
            $clients = ClientResource::collection(
                Client::with('motor')->where('name', 'like', '%' . $request->search . '%')->limit(50)->get()
            );
        }

        return inertia()->modal('Client/SearchClient', [
            'query'   => (object) $request->query(),
            'clients' => $clients,
        ])->baseRoute('clients');
    }
}
