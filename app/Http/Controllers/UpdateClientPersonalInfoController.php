<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\UpdatesSingleField;
use App\Models\Client;
use Illuminate\Http\Request;

class UpdateClientPersonalInfoController extends Controller
{
    use UpdatesSingleField;

    public function personal(Request $request, Client $client, string $field)
    {
        $message = $this->updateField($request, $client, $field, [
            'dob' => ['required', 'date'],
            'date_of_agreement' => ['required', 'date'],
        ]);

        return back()->with('toast', $message);
    }
}
