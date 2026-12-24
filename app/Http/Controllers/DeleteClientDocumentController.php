<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Motor;
use App\Models\Referee;
use Illuminate\Support\Facades\DB;

class DeleteClientDocumentController extends Controller
{
    public function __invoke(Motor $motor)
    {
        $client = $motor->client;

        // A client must keep at least one motor; delete the client instead
        if ($client->motor()->count() <= 1) {
            return back()->with('toast', 'A client must keep at least one motor.');
        }

        DB::transaction(function () use ($motor) {
            Referee::where('client_id', $motor->client_id)->where('common_set_key', $motor->common_set_key)->delete();
            Loan::where('client_id', $motor->client_id)->where('common_set_key', $motor->common_set_key)->delete();
            $motor->delete();
        });

        return redirect()->route('client.show', $client)->with('toast', 'Motor archived!');
    }
}
