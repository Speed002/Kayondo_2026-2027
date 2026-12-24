<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DeleteClientController extends Controller
{
    public function __invoke(Client $client)
    {
        // Remove uploaded files (stored on the public disk) and the profile photo (public/client-photos)
        foreach ($client->files as $file) {
            Storage::disk('public')->delete($file->file_path);
        }

        if ($client->profile_photo_path && file_exists(public_path($client->profile_photo_path))) {
            @unlink(public_path($client->profile_photo_path));
        }

        DB::transaction(function () use ($client) {
            $client->files()->delete();
            $client->motor()->delete();
            $client->referee()->delete();
            $client->loan()->delete();
            $client->delete();
        });

        return redirect()
            ->route('clients')
            ->with('toast', 'You just removed a client');
    }
}
