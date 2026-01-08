<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CasesSeeder extends Seeder
{
    
    public function run(): void
    {
        $json = file_get_contents('https://deskplan.lv/muita/app.json');
        $data = json_decode($json, true);
        $cases = $data['cases'] ?? [];
        
        foreach ($cases as $c) {
            $originCountry = $c['origin_country'] ?? null;
            $destCountry = $c['destination_country'] ?? null;
            
            if ($originCountry && strlen($originCountry) !== 2) {
                $originCountry = strtoupper(substr($originCountry, 0, 2));
            }
            
            if ($destCountry && strlen($destCountry) !== 2) {
                $destCountry = strtoupper(substr($destCountry, 0, 2));
            }
           
            $hsCode = $c['hs_code'] ?? null;
            if ($hsCode && !preg_match('/^\d{10}$/', $hsCode)) {
                $hsCode = null; 
            }
            
            // Validate status
            $validStatuses = ['new', 'screening', 'in_inspection', 'on_hold', 'released', 'closed'];
            $status = in_array($c['status'] ?? null, $validStatuses) ? $c['status'] : 'new';
            
            DB::table('cases')->insert([
                'id' => $c['id'],
                'external_ref' => $c['external_ref'] ?? null,
                'status' => $status,
                'priority' => $c['priority'] ?? null,
                'arrival_ts' => $c['arrival_ts'] ?? null,
                'checkpoint_id' => $c['checkpoint_id'] ?? null,
                'origin_country' => $originCountry,
                'destination_country' => $destCountry,
                'hs_code' => $hsCode,

                'risk_flags' => json_encode($c['risk_flags'] ?? []),

                'declarant_id' => $c['declarant_id'] ?? null,
                'consignee_id' => $c['consignee_id'] ?? null,
                'vehicle_id' => $c['vehicle_id'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

    }
}
