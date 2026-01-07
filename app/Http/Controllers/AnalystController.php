<?php

namespace App\Http\Controllers;
use App\Models\CustomsCase;
use App\Models\Inspection;
use Illuminate\Http\Request;
use App\Services\RiskAnalysisService;


class AnalystController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = CustomsCase::query();
        
        if ($search) {
            $query->where('id', 'like', '%' . $search . '%');
        }
        
        $cases = $query->paginate(25)->appends($request->query());
        return view('analyst.cases', compact('cases', 'search'));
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

}
