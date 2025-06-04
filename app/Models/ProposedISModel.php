<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposedISModel extends Model
{
    use HasFactory;
    protected $table = 'tblinfo_systems';
    protected $primaryKey = 'sys_id';
    protected $fillable = [
        'sys_agn_id',
        'sys_name',
        'sys_class',
        'sys_rank',
        'sys_desc',
        'sys_yr_start',
        'sys_yr_end',
        'sys_status',
        'sys_strategy',
        'sys_scheme',
        'sys_int_user',
        'sys_ext_user',
        'sys_owner',
        'sys_dbname',
        'sys_dbid',
        'sys_parent'
    ];
    public $timestamps = false;
}
