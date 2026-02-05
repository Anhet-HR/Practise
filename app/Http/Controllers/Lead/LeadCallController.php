<?php

namespace App\Http\Controllers\Lead;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadCall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadCallController extends Controller
{
    public function index(Lead $lead)
    {
        $calls = $lead->calls()->with('creator')->orderBy('call_date', 'desc')->get();
        return response()->json($calls);
    }

    public function store(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'call_date' => 'required|date',
            'number' => 'required|string|max:255',
            'type' => 'required|in:incoming,outgoing',
            'duration' => 'nullable|integer',
            'subject' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();
        $call = $lead->calls()->create($validated);

        // Log activity
        $lead->activities()->create([
            'activity_type' => 'call_logged',
            'title' => 'Call Logged',
            'description' => ucfirst($validated['type']) . ' call logged by ' . Auth::user()->name,
            'activity_date' => now(),
            'created_by' => Auth::id(),
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Call logged successfully.']);
        }

        return back()->with('success', 'Call logged successfully.');
    }

    public function update(Request $request, LeadCall $call)
    {
        $validated = $request->validate([
            'call_date' => 'required|date',
            'number' => 'required|string|max:255',
            'type' => 'required|in:incoming,outgoing',
            'duration' => 'nullable|integer',
            'subject' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        $call->update($validated);
        
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Call updated successfully.']);
        }
        
        return back()->with('success', 'Call updated successfully.');
    }

    public function destroy(Request $request, LeadCall $call)
    {
        $call->delete();
        
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Call deleted successfully.']);
        }
        
        return back()->with('success', 'Call deleted successfully.');
    }
}
