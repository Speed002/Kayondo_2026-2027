<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\UpdatesSingleField;
use App\Models\Referee;
use Illuminate\Http\Request;

class UpdateClientRefereeInfoController extends Controller
{
    use UpdatesSingleField;

    public function __invoke(Request $request, Referee $referee, string $field)
    {
        return back()->with('toast', $this->updateField($request, $referee, $field));
    }
}
