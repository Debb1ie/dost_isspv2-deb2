<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ICTOrgStructureDiagram extends Model
{
    use HasFactory;
    protected $table = 'tblict_org_structure';
    protected $primaryKey = 'org_id';
    protected $fillable = [
        'org_ssp_id',
        'org_pos_type',
        'org_position',
        'org_sg',
        'org_no_personnel',
        'org_chart_type',
    ];
    public $timestamps = false;
}
