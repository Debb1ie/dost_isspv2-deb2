<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceRequirementsModel extends Model
{
    use HasFactory;
    protected $table = 'tblict_equipment_services';
    protected $primaryKey = 'ict_id';
    protected $fillable = [
        'ict_agn_id',
        'ict_ofc_id',
        'ict_category',
        'ict_prj_id',
        'ict_aclass',
        'ict_itm_id',
        'ict_name',
    ];
    public $timestamps = false;
}
