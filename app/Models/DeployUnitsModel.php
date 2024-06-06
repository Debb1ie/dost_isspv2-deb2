<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeployUnitsModel extends Model
{
    use HasFactory;
    protected $table = 'tbldeploy_units';
    protected $primaryKey = 'unit_id';
    protected $fillable = [
        'unit_rr_id',
        'unit_year',
        'unit_qty',
        'unit_cost',
    ];
    public $timestamps = false;
}
