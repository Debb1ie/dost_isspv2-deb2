<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceOrganizationalStructure extends Model
{
    use HasFactory;
    protected $table = 'tblissp_diagrams';
    protected $primaryKey = 'ssp_id';
    protected $fillable = [
        'ssp_id',
        'ssp_mssn_critical',
        'ssp_ofc_automation',
        'ssp_web_presence',
        'ssp_isdiagram',
        'ssp_ntwrklayout',
        'ssp_ict_orgchart',
        'ssp_ict_orgplcmnt',
    ];
    public $timestamps = false;
}
