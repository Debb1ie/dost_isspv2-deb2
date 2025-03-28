<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisionMissionStatement extends Model
{
    use HasFactory;
    protected $table = 'tbldost_agency_profiles';
    protected $primaryKey = 'agn_id';
    protected $fillable = [
        'agn_id',
        'agn_mndt_legal',
        'agn_mndt_func',
        'agn_vision',
        'agn_mission',
        'agn_func_chart',
        'agn_org_chart',
        'agn_ict_orgchart',
        'agn_org_outcome',
        'agn_outcome',
    ];

    public $timestamps = false;
}
