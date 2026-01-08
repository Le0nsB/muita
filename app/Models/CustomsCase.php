<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Document;
use App\Models\Vehicles;
use App\Models\Inspection;

class CustomsCase extends Model
{
     use HasFactory;

    protected $table = 'cases';
    public $incrementing = false; 

    protected $fillable = [
        'id',
        'external_ref',
        'status',
        'priority',
        'arrival_ts',
        'checkpoint_id',
        'origin_country',
        'destination_country',
        'hs_code',
        'risk_flags',
        'declarant_id',
        'consignee_id',
        'vehicle_id',
    ];

    public function documents()
        {
            return $this->hasMany(Document::class, 'case_id');
        }

    public function vehicle()
    {
        return $this->belongsTo(Vehicles::class, 'vehicle_id');
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class, 'case_id');
    }

    protected $casts = [
    'risk_flags' => 'array',
];
}
