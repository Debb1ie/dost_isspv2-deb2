<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ISPStatusModel extends Model
{
    use HasFactory;
    protected $table = 'tblissp_status';
    protected $primaryKey = 'sts_agn_id';
    protected $fillable = [
        'sts_agn_id',
        'sts_ssp_id',
        'sts_time',
        'sts_stage',
        'sts_remarks',
        'sts_usr_id',
    ];
    public $timestamps = false;
}
