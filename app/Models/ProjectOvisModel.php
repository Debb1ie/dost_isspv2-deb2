<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectOvisModel extends Model
{
    use HasFactory;
    protected $table = 'tblict_project_ovis';
    protected $primaryKey = 'ovi_id';
    protected $fillable = [
        'ovi_msm_id',
        'ovi_indicator',
        'ovi_baseline',
        'ovi_target',
    ];
    public $timestamps = false;
}
