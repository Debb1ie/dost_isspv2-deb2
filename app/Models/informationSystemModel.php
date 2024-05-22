<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class informationSystemModel extends Model
{
    use HasFactory;
    // protected $table = 'information_system';
    // protected $primaryKey = 'information_system_id';
    // protected $fillable = [
    //     'name_info_system',
    //     'name_sub_system',
    //     'description',
    //     'status',
    //     'dev_strategy',
    //     'com_scheme',
    //     'internal_user',
    //     'external_user',
    //     'owners',
    // ];

    protected $table = 'tblinfo_systems';
    protected $primaryKey = 'sys_id';
    protected $fillable = [
        'sys_ssp_id',
        'sys_name',
        'sys_rank',
        'sys_desc',
        'sys_yr_start',
        'sys_yr_end',
        'sys_status',
        'sys_strategy',
        'sys_scheme',
        'sys_int_user',
        'sys_int_user',
        'sys_owner',
        'sys_parent',
    ];
    public $timestamps = false;
}
