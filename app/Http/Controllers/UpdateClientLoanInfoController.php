<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\UpdatesSingleField;
use App\Models\Loan;
use Illuminate\Http\Request;

class UpdateClientLoanInfoController extends Controller
{
    use UpdatesSingleField;

    public function __invoke(Request $request, Loan $loan, string $field)
    {
        $money = ['required', 'integer', 'min:0'];

        $message = $this->updateField($request, $loan, $field, [
            'initial_deposit'    => $money,
            'weekly_deposit'     => $money,
            'selling_price'      => $money,
            'total_weeks'        => ['required', 'integer', 'min:1'],
            'agreed_months'      => ['required', 'numeric', 'min:0'],
            'starting_week_date' => ['required', 'date'],
        ]);

        return back()->with('toast', $message);
    }
}
