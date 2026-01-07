<?php
namespace App\Services;

use App\Models\CustomsCase;
use App\Models\Inspection;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;  

class RiskAnalysisService
{
    public function calculate(CustomsCase $case)
    {
        $points = 1;

        if (in_array($case->origin_country, ['RU', 'BY', 'UA', 'KP'])) {
            $points += 4;
        } elseif (in_array($case->origin_country, ['MD', 'GE', 'TR'])) {
            $points += 2;
        }

        if (in_array($case->destination_country, ['RU', 'BY', 'UA', 'KP'])) {
            $points += 2;
        }

        if ($case->priority === 'high') {
            $points += 2;
        } elseif ($case->priority === 'medium') {
            $points += 1;
        }

        if (!empty($case->risk_flags)) {
            $points += count($case->risk_flags) * 2;
        }

        if ($points >= 8) {
            $riskLevel = 'high';
        } elseif ($points >= 5) {
            $riskLevel = 'medium';
        } else {
            $riskLevel = 'low';
        }

        $case->risk_score = $points;
        $case->risk_level = $riskLevel;
        $case->save();

        if ($riskLevel === 'high') {
            $this->createAutoInspection($case);
        }
    }

    private function createAutoInspection(CustomsCase $case)
    {
        if (Inspection::where('case_id', $case->id)->exists()) {
            return;
        }
        
        $inspectionId = 'insp-' . str_pad(Inspection::count() + 1, 6, '0', STR_PAD_LEFT);
        
        $types = ['document', 'xray', 'physical'];
        $type = $types[rand(0, 2)];
        
        $inspector = DB::table('users')
            ->where('role', 'inspector')
            ->where('active', true)
            ->inRandomOrder()
            ->first()?->id ?? 'unassigned';
        
        $checks = [
            ['name' => 'Dokumentu pārbaude', 'result' => 'pending'],
            ['name' => 'Fiziskā pārbaude', 'result' => 'pending']
        ];
        
        Inspection::create([
            'id' => $inspectionId,
            'case_id' => $case->id,
            'type' => $type,
            'requested_by' => 'risk-engine',
            'start_ts' => now(),
            'location' => 'RIX-CP-01',
            'checks' => $checks,
            'assigned_to' => $inspector,
        ]);
    }

}
