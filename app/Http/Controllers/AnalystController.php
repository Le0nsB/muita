<?php

namespace App\Http\Controllers;
use App\Models\CustomsCase;
use App\Models\Inspection;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use App\Services\RiskAnalysisService;


class AnalystController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $vehicleSearch = $request->get('vehicle');
        $company = $request->get('company');
        $statusFilter = $request->get('status');
        
        $query = CustomsCase::with(['inspections.assignedTo', 'vehicle']);
        
        if ($search) {
            $query->where('id', 'like', '%' . $search . '%');
        }
        
        if ($vehicleSearch) {
            $query->whereHas('vehicle', function ($q) use ($vehicleSearch) {
                $q->where('plate_no', 'like', '%' . $vehicleSearch . '%');
            });
        }
        
        if ($company) {
            $query->where(function ($q) use ($company) {
                $q->where('declarant_id', 'like', '%' . $company . '%')
                  ->orWhere('consignee_id', 'like', '%' . $company . '%');
            });
        }
        
        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }
        
        $totalCases = CustomsCase::count();
        $newCount = CustomsCase::where('status', 'new')->count();
        $screeningCount = CustomsCase::where('status', 'screening')->count();
        $inInspectionCount = CustomsCase::where('status', 'in_inspection')->count();
        $onHoldCount = CustomsCase::where('status', 'on_hold')->count();
        $releasedCount = CustomsCase::where('status', 'released')->count();
        $closedCount = CustomsCase::where('status', 'closed')->count();
        
        // Risk level distribution
        $highRiskCount = CustomsCase::where('risk_level', 'high')->count();
        $mediumRiskCount = CustomsCase::where('risk_level', 'medium')->count();
        $lowRiskCount = CustomsCase::where('risk_level', 'low')->count();
        $noRiskCount = CustomsCase::whereNull('risk_level')->count();
        
        // Inspector workload
        $inspectorStats = User::where('role', 'inspector')
            ->where('active', true)
            ->withCount(['inspections' => function($q) {
                $q->whereHas('case', function($query) {
                    $query->whereIn('status', ['in_inspection', 'on_hold']);
                });
            }])
            ->orderBy('inspections_count', 'desc')
            ->limit(10)
            ->get();
        
        $cases = $query->paginate(25)->appends($request->query());
        return view('analyst.cases', compact(
            'cases', 'search', 'vehicleSearch', 'company', 'statusFilter', 
            'totalCases', 'newCount', 'screeningCount', 'inInspectionCount', 'onHoldCount', 'releasedCount', 'closedCount',
            'highRiskCount', 'mediumRiskCount', 'lowRiskCount', 'noRiskCount',
            'inspectorStats'
        ));
    }


    public function runRisk($id, RiskAnalysisService $service)
    {
        $case = CustomsCase::findOrFail($id);
        $service->calculate($case);
        
        return back()->with('success', 'Risk analysis completed. Risk Level: ' . ucfirst($case->risk_level) . ' (Score: ' . $case->risk_score . ')');
    }

    public function runAllRisk(RiskAnalysisService $service)
    {
        $cases = CustomsCase::where('risk_level', null)->get();
        $count = 0;
        
        foreach ($cases as $case) {
            $service->calculate($case);
            $count++;
        }
        
        return back()->with('success', "Risk analysis completed for {$count} cases.");
    }

    public function createInspection(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|in:document,xray,physical',
            'inspector_id' => 'required|exists:users,id',
        ]);

        $inspector = User::findOrFail($request->inspector_id);
        if ($inspector->role !== 'inspector') {
            return back()->withErrors(['inspector_id' => 'Selected user is not an inspector.']);
        }

        if (!$inspector->active) {
            return back()->withErrors(['inspector_id' => 'Selected inspector is not active.']);
        }

        $case = CustomsCase::findOrFail($id);

        $inspectionId = 'insp-' . str_pad(Inspection::count() + 1, 6, '0', STR_PAD_LEFT);

        Inspection::create([
            'id' => $inspectionId,
            'case_id' => $case->id,
            'type' => $request->type,
            'requested_by' => auth()->id(),
            'assigned_to' => $request->inspector_id,
            'start_ts' => now(),
            'location' => 'RIX-CP-01',
            'checks' => [
                ['name' => 'Manual inspection requested by analyst', 'result' => 'pending']
            ],
        ]);

        $oldStatus = $case->status;
        $case->status = 'in_inspection';
        $case->save();

        AuditLog::log('inspection_created', Inspection::class, $inspectionId, [
            'type' => $request->type,
            'inspector' => $inspector->username,
            'case_id' => $case->id,
        ]);

        AuditLog::log('status_changed', CustomsCase::class, $case->id, [
            'old_status' => $oldStatus,
            'new_status' => 'in_inspection',
            'reason' => 'Manual inspection created',
        ]);

        return back()->with('success', 'Inspection created and assigned to inspector.');
    }

    public function fixOrphanedCases()
    {
        $orphanedCases = CustomsCase::where('status', 'in_inspection')
            ->whereDoesntHave('inspections')
            ->get();

        $count = 0;
        foreach ($orphanedCases as $case) {
            $case->status = 'screening';
            $case->save();
            $count++;
        }

        return back()->with('success', "Fixed {$count} orphaned cases (changed from in_inspection to screening).");
    }

}
