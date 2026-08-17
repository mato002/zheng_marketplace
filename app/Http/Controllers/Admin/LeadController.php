<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Support\AdminTable;
use App\Support\LeadSpamGuard;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $leads = AdminTable::query('leads', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        return view('admin.leads.index', compact('leads'));
    }

    public function show(Lead $lead)
    {
        if ($lead->status === 'new') {
            $lead->update(['status' => 'contacted']);
        }

        $duplicateCount = LeadSpamGuard::duplicateCountForName($lead->customer_name);

        return view('admin.leads.show', compact('lead', 'duplicateCount'));
    }

    public function update(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,negotiating,completed,closed,spam',
        ]);

        $lead->update($validated);

        return back()->with('success', 'Lead status updated.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('success', 'Lead deleted successfully.');
    }

    public function destroyDuplicates(Lead $lead)
    {
        $name = LeadSpamGuard::normalizeName($lead->customer_name);

        if ($name === '') {
            return back()->with('error', 'This lead has no name to match against.');
        }

        $deleted = Lead::query()
            ->whereRaw('LOWER(TRIM(customer_name)) = ?', [$name])
            ->delete();

        return redirect()
            ->route('admin.leads.index', ['search' => $lead->customer_name])
            ->with('success', "{$deleted} lead(s) with the name \"{$lead->customer_name}\" were deleted.");
    }
}
