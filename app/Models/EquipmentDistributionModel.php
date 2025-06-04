<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipmentDistributionModel extends Model
{
    use HasFactory;
    protected $table = 'tblict_equipment_distributions';
    // protected $primaryKey = 'dst_res_id';
    protected $fillable = [
        'dst_ict_id',
        'dst_res_id',
        'dst_year',
        'dst_qty',
        'dst_cost',
    ];
    public $timestamps = false;
}
