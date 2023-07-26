<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisionMissionStatement extends Model
{
    use HasFactory;
    protected $table = 'tbl_vision_mission_statement';
    protected $primaryKey = 'org_id';
    protected $fillable = [
        'legal_basis',
        'functions',
        'mission',
        'vission',
    ];
}
