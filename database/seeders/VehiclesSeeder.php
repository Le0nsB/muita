<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class VehiclesSeeder extends Seeder
{
   
    public function run(): void
    {
        $json = file_get_contents('https://deskplan.lv/muita/app.json');
        $data = json_decode($json, true); 
        $vehicles = $data['vehicles'] ?? [];    

        foreach ($vehicles as $v) {
            $country = $v['country'] ?? null;
            if ($country && strlen($country) !== 2) {
                $country = strtoupper(substr($country, 0, 2));
            }
            
            $vin = $v['vin'] ?? null;
            if ($vin && strlen($vin) !== 17) {
                $vin = null; 
            }
            
            DB::table('vehicles')->insert([
                'id' => $v['id'] ?? null,
                'plate_no' => $v['plate_no'] ?? null,
                'country' => $country,
                'make' => $v['make'] ?? null,
                'model' => $v['model'] ?? null,
                'vin' => $vin,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
