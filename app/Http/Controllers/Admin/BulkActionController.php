<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminBulkActions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BulkActionController extends Controller
{
    public function __invoke(Request $request, string $resource): RedirectResponse
    {
        abort_unless(AdminBulkActions::supports($resource), 404);

        $validated = $request->validate([
            'action' => ['required', Rule::in(array_keys(AdminBulkActions::actionLabels($resource)))],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'min:1'],
        ]);

        $result = AdminBulkActions::run(
            $resource,
            $validated['action'],
            array_values(array_unique($validated['ids'])),
            $request->user()
        );

        $redirect = redirect()->back();

        if ($result['updated'] === 0 && $result['skipped'] > 0) {
            return $redirect->with('error', $result['message']);
        }

        return $redirect->with('success', $result['message']);
    }
}
