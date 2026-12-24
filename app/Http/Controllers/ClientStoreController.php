<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientStoreRequest;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class ClientStoreController extends Controller
{
    public function __invoke(ClientStoreRequest $request)
    {
        $user = $request->user();

        // One key ties this motor to its loan and referee records
        $key = $user->generateUniqueNumber(now()->timestamp);

        $client = DB::transaction(function () use ($request, $user, $key) {
            $client = $user->clients()->create($request->only([
                'name', 'nin', 'dob', 'contact', 'occupation', 'residence', 'stage_name',
                'date_of_agreement', 'father_name', 'father_contact', 'mother_name', 'mother_contact',
            ]));

            $client->motor()->create($request->only([
                'type', 'make', 'color', 'chasis', 'engine', 'condition', 'registration', 'registered_names',
            ]) + ['common_set_key' => $key]);

            $client->referee()->create($request->only([
                'referee_one_name', 'referee_one_contact', 'referee_one_relationship',
                'referee_two_name', 'referee_two_contact', 'referee_two_relationship',
                'stage_chairperson_name', 'stage_chairperson_contact',
                'lc_chairperson_name', 'lc_chairperson_contact',
            ]) + ['common_set_key' => $key]);

            $client->loan()->create($request->only([
                'initial_deposit', 'weekly_deposit', 'agreed_months', 'total_weeks',
                'selling_price', 'starting_week_date', 'agreement_place',
            ]) + ['common_set_key' => $key]);

            return $client;
        });

        return redirect()
            ->route('client.show', $client)
            ->with('toast', 'Client created successfully!');
    }
}
