<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\UpdatesSingleField;
use App\Models\Motor;
use Illuminate\Http\Request;

class UpdateClientMotorInfoController extends Controller
{
    use UpdatesSingleField;

    public function __invoke(Request $request, Motor $motor, string $field)
    {
        return back()->with('toast', $this->updateField($request, $motor, $field));
    }
}
