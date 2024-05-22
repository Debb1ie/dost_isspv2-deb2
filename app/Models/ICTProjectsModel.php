<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ICTProjectsModel extends Model
{
    use HasFactory;

    protected $table = 'tblict_projects';
    protected $primaryKey = 'prj_id';
    protected $fillable = [
        'prj_ssp_id',
        'prj_name',
        'prj_rank',
        'prj_objectives',
        'prj_yr_start',
        'prj_yr_end',
        'prj_deliverables',
        'prj_lead_agn_id',
        'prj_implmnt_agncy',
        'prj_category',
    ];
    public $timestamps = false;
}
