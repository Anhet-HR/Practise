<?php

namespace App\Http\Controllers\Lead;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadCall;
use App\Models\LeadType;
use App\Models\StatusSource;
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
            'lead_response' => 'nullable|exists:status_sources,id',
            'likely_purchase' => 'nullable|exists:lead_types,likely_purchase',
        ]);

        $validated['created_by'] = Auth::id();
        $call = $lead->calls()->create($validated);

        // Sync lead likely_purchase / lead_type from latest follow-up
        $this->syncLeadLikelyPurchase($lead);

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
            'lead_response' => 'nullable|exists:status_sources,id',
            'likely_purchase' => 'nullable|exists:lead_types,likely_purchase',
        ]);

        $call->update($validated);

        // Sync lead likely_purchase / lead_type from latest follow-up
        $this->syncLeadLikelyPurchase($call->lead);
        
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Call updated successfully.']);
        }
        
        return back()->with('success', 'Call updated successfully.');
    }

    public function destroy(Request $request, LeadCall $call)
    {
        $lead = $call->lead;
        $call->delete();

        // Re-sync after deletion (in case latest follow-up was removed)
        if ($lead) {
            $this->syncLeadLikelyPurchase($lead);
        }
        
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Call deleted successfully.']);
        }
        
        return back()->with('success', 'Call deleted successfully.');
    }

    /**
     * Ensure the lead's likely_purchase and lead_type_id follow the latest follow-up.
     */
    protected function syncLeadLikelyPurchase(Lead $lead): void
    {
        // Get the latest follow-up that has a likely_purchase set
        $latestCall = $lead->calls()
            ->whereNotNull('likely_purchase')
            ->orderBy('call_date', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        if (!$latestCall) {
            return;
        }

        $lead->likely_purchase = $latestCall->likely_purchase;

        // Sync lead response and lead status from latest follow-up if available
        if (!empty($latestCall->lead_response)) {
            $statusSource = StatusSource::with('leadStatus')->find($latestCall->lead_response);
            if ($statusSource) {
                // Store the selected response on the lead
                $lead->lead_response_id = $statusSource->id;

                // Align lead stage (lead_status_id) with the master mapping (Active / Closed)
                if ($statusSource->lead_status_id) {
                    $lead->lead_status_id = $statusSource->lead_status_id;
                }
            }
        }

        // Map likely_purchase string to a LeadType (Hot/Warm/Cold)
        $leadType = LeadType::where('likely_purchase', $latestCall->likely_purchase)->first();
        if ($leadType) {
            $lead->lead_type_id = $leadType->id;
        }

        $lead->save();
    }
}
