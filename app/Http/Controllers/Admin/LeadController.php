<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Support\AdminTable;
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
        // Mark as read if it was new
        if ($lead->status === 'new') {
            $lead->update(['status' => 'contacted']);
        }
        
        return view('admin.leads.show', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,negotiating,completed,closed',
        ]);

        $lead->update($validated);

        return back()->with('success', 'Lead status updated.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->route('admin.leads.index')->with('success', 'Lead deleted successfully.');
    }
}
