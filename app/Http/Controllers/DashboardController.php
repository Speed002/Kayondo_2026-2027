<?php

namespace App\Http\Controllers;

use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Models\Loan;
use App\Models\Motor;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $startOfMonth = now()->startOfMonth();

        return inertia()->render('Dashboard', [
            'stats' => [
                'clients'          => Client::count(),
                'vehicles'         => Motor::count(),
                'portfolio_value'  => (int) Loan::sum('selling_price'),
                'deposits_value'   => (int) Loan::sum('initial_deposit'),
                'new_this_month'   => Motor::where('created_at', '>=', $startOfMonth)->count(),
                'weekly_expected'  => (int) Loan::sum('weekly_deposit'),
            ],
            'latest_clients' => ClientResource::collection(
                Client::with('motor')->latest()->limit(6)->get()
            ),
        ]);
    }
}
