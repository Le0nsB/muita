<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class InspectionsSeeder extends Seeder
{

    public function run(): void
    {
        $json = file_get_contents('https://deskplan.lv/muita/app.json');
        $data = json_decode($json, true);
        $inspections = $data['inspections'] ?? [];

        $inspectors = DB::table('users')
            ->where('role', 'inspector')
            ->where('active', true)
            ->pluck('id')
            ->toArray();

        foreach ($inspections as $i) {
            $assignedTo = $i['assigned_to'] ?? null;
            if ($assignedTo && str_starts_with($assignedTo, 'user')) {
                $num = substr($assignedTo, 4);
                $assignedTo = 'usr-' . str_pad($num, 6, '0', STR_PAD_LEFT);
                
                $userRole = DB::table('users')
                    ->where('id', $assignedTo)
                    ->value('role');
                
                if ($userRole !== 'inspector') {
                    $assignedTo = !empty($inspectors) ? $inspectors[array_rand($inspectors)] : null;
                }
            }
            
            DB::table('inspections')->insert([
                'id' => $i['id'],
                'case_id' => $i['case_id'] ?? null,
                'type' => $i['type'] ?? null,
                'requested_by' => $i['requested_by'] ?? null,
                'start_ts' => $i['start_ts'] ?? null,
                'location' => $i['location'] ?? null,
                'checks' => json_encode($i['checks'] ?? []), 
                'assigned_to' => $assignedTo,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
