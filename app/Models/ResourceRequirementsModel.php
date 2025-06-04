<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceRequirementsModel extends Model
{
    use HasFactory;
    protected $table = 'tblresource_requirements';
    protected $primaryKey = 'res_id';
    protected $fillable = [
        'res_agn_id',
        'res_ofc_id',
        'res_category',
        'res_classif',
        'res_classif_related',
        'res_classif_rel_name',
        'res_aclass',
        'res_itm_id',
        'res_name',
        'res_ict_ongoing'
    ];
    public $timestamps = false;
}
