<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Shared logic for the inline "edit one field" forms on the client pages.
 * Only real, editable columns of the model can be changed (previously any
 * column name in the URL, including ids, could be overwritten).
 */
trait UpdatesSingleField
{
    protected function updateField(Request $request, Model $model, string $field, array $rules = []): string
    {
        $editable = array_diff($model->getFillable(), ['common_set_key', 'profile_photo_path', 'user_id', 'client_id']);
        abort_unless(in_array($field, $editable, true), 404);

        $validated = $request->validate([
            $field => $rules[$field] ?? ['required', 'string', 'max:255'],
        ]);

        $model->update([$field => $validated[$field]]);

        return ucfirst(str_replace('_', ' ', $field)) . ' updated successfully';
    }
}
