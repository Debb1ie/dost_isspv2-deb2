<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PmfModel extends Model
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

    // Relationship to fetch project name
    public function project()
    {
        return $this->belongsTo(ProjectOvisModel::class, 'msm_prj_id', 'prj_id');
    }

    // Relationship to fetch project category
    public function category()
    {
        return $this->belongsTo(ProjectOvisModel::class, 'msm_hierarchy', 'prj_category');
    }
}