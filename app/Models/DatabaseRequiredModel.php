<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatabaseRequiredModel extends Model
{
    use HasFactory;
    protected $table = 'tblinfo_system_databases';
    protected $primaryKey = 'db_id';
    protected $fillable = [
        'db_agn_id',
        'db_name',
        'db_desc',
        'db_status',
        'db_storage',
        'db_int_user',
        'db_ext_user',
        'db_owner',
        'db_infosys',
        'db_yr_start',
        'db_yr_end'
    ];
    public $timestamps = false;
}
