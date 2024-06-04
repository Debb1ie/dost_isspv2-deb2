<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceRequirementsModel extends Model
{
    use HasFactory;
    protected $table = 'tblresource_requirements';
    protected $primaryKey = 'rr_id';
    protected $fillable = [
        'rr_proj_id',
        'rr_ict_item_id',
        'rr_allot_class',
        'rr_office_id',
        'rr_agn_id',
        'created_at',
        'updated_at',
    ];
    public $timestamps = false;
}
