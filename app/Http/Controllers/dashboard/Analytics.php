<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadStatus;
use App\Models\LeadSource;
use App\Models\Segment;
use App\Models\VehicleModel;
use Illuminate\Support\Facades\DB;

class Analytics extends Controller
{
    public function index()
    {
        $currentYear = now()->year;

        // KPI Cards
        $totalLeads = Lead::count();
        $newToday = Lead::whereDate('created_at', today())->count();

        $bookedStatus = LeadStatus::where('name', 'like', '%book%')->first();
        $bookedLeads = $bookedStatus
            ? Lead::where('lead_status_id', $bookedStatus->id)->count()
            : 0;

        $conversionRate = $totalLeads > 0
            ? round(($bookedLeads / $totalLeads) * 100, 1)
            : 0;

        // Leads by Month (current year)
        $monthlyRaw = Lead::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $leadsMonthly = [
            'labels' => $monthNames,
            'data'   => array_map(fn($m) => $monthlyRaw[$m] ?? 0, range(1, 12)),
        ];

        // Leads by Status
        $statusGroups = Lead::select('lead_status_id', DB::raw('COUNT(*) as count'))
            ->with('leadStatus')
            ->whereNotNull('lead_status_id')
            ->groupBy('lead_status_id')
            ->get();

        $leadsByStatus = [
            'labels' => $statusGroups->map(fn($r) => $r->leadStatus?->name ?? 'Unknown')->values()->toArray(),
            'data'   => $statusGroups->pluck('count')->values()->toArray(),
        ];

        // Leads by Source
        $sourceGroups = Lead::select('lead_source_id', DB::raw('COUNT(*) as count'))
            ->with('leadSource')
            ->whereNotNull('lead_source_id')
            ->groupBy('lead_source_id')
            ->orderByDesc('count')
            ->limit(8)
            ->get();

        $leadsBySource = [
            'labels' => $sourceGroups->map(fn($r) => $r->leadSource?->campaign ?? 'Unknown')->values()->toArray(),
            'data'   => $sourceGroups->pluck('count')->values()->toArray(),
        ];

        // Leads by Segment
        $segmentGroups = Lead::select('segment_id', DB::raw('COUNT(*) as count'))
            ->with('segment')
            ->whereNotNull('segment_id')
            ->groupBy('segment_id')
            ->get();

        $leadsBySegment = [
            'labels' => $segmentGroups->map(fn($r) => $r->segment?->name ?? 'Unknown')->values()->toArray(),
            'data'   => $segmentGroups->pluck('count')->values()->toArray(),
        ];

        // Top Vehicle Models
        $modelGroups = Lead::select('vehicle_model_id', DB::raw('COUNT(*) as count'))
            ->with('vehicleModel')
            ->whereNotNull('vehicle_model_id')
            ->groupBy('vehicle_model_id')
            ->orderByDesc('count')
            ->limit(7)
            ->get();

        $topVehicleModels = [
            'labels' => $modelGroups->map(fn($r) => $r->vehicleModel?->name ?? 'Unknown')->values()->toArray(),
            'data'   => $modelGroups->pluck('count')->values()->toArray(),
        ];

        return view('content.dashboard.dashboards-analytics', compact(
            'totalLeads',
            'newToday',
            'bookedLeads',
            'conversionRate',
            'leadsMonthly',
            'leadsByStatus',
            'leadsBySource',
            'leadsBySegment',
            'topVehicleModels'
        ));
    }
}
