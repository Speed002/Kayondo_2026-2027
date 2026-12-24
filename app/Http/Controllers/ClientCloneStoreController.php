<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientCloneStoreRequest;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class ClientCloneStoreController extends Controller
{
    /**
     * Copy the client's first motor, referee and loan records into a new set
     * (new common_set_key) with a new registration number.
     */
    public function __invoke(ClientCloneStoreRequest $request)
    {
        $client = Client::findOrFail($request->id);
        $key = $request->user()->generateUniqueNumber(now()->timestamp);

        $newMotor = DB::transaction(function () use ($client, $request, $key) {
            $newMotor = null;

            foreach (['motor', 'referee', 'loan'] as $relation) {
                $original = $client->{$relation}()->oldest('id')->first();

                if (! $original) {
                    continue;
                }

                $copy = $original->replicate();
                $copy->common_set_key = $key;
                $copy->client_id = $client->id;

                if ($relation === 'motor') {
                    $copy->registration = $request->registration;
                }

                $copy->save();

                if ($relation === 'motor') {
                    $newMotor = $copy;
                }
            }

            return $newMotor;
        });

        $message = 'New vehicle added for ' . $client->name;

        return $newMotor
            ? redirect()->route('client-motor', [$client, $newMotor])->with('toast', $message)
            : redirect()->route('client.show', $client)->with('toast', $message);
    }
}
