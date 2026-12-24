<?php

namespace App\Http\Controllers;

use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientIndexController extends Controller
{
    public function __invoke(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $clients = Client::query()
            ->select('id', 'name', 'profile_photo_path', 'contact', 'residence', 'stage_name', 'created_at')
            ->with('motor')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
            ->latest()
            ->paginate(18)
            ->withQueryString();

        return inertia()->render('Client/Clients', [
            'clients' => ClientResource::collection($clients),
            'search'  => $search,
        ]);
    }
}
