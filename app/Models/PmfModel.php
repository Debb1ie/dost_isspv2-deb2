<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PmfModel extends Model
{
    use HasFactory;
    protected $table = 'performance_measurement_framework';
    protected $primaryKey = 'pmf_id';
    protected $fillable = [
        'hierarchy_targeted',
        'ovi',
        'baseline_data',
        'targets',
        'data_collection_method',
        'res_collect_data',
    ];
    public $timestamps = false;
}
