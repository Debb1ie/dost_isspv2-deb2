<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlteredDataForVersioningModel extends Model
{
    use HasFactory;
    protected $table = 'tblaltered_data';
    protected $primaryKey = 'alt_id';

    protected $fillable = [
        'alt_id',
        'alt_agn_id',
        'alt_ssp_id',
        'alt_field',
        'alt_value',
        'alt_mfo_id',
        'alt_ops_id',
        'alt_con_id',
        'alt_ssp_version',
        'alt_dt_revised',
    ];

    public $timestamps = false;
}
