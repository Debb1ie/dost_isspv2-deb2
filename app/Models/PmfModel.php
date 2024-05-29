<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PMFModel extends Model
{
    use HasFactory;
    protected $table = 'tblict_project_measurements';
    protected $primaryKey = 'msm_id';
    protected $fillable = [
        'msm_prj_id',
        'msm_hierarchy',
        'msm_outcome',
        'msm_method',
        'msm_rspnsble',
    ];
    public $timestamps = false;
}
