<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditTrailLogsModel extends Model
{
    use HasFactory;
    protected $table = 'tblaudit_trail_logs';
    protected $primaryKey = 'log_id ';
    protected $fillable = [
        'log_usr_id',
        'log_ssp_id',
        'log_agn_id',
        'log_action',
        'log_module',
        'log_mod_field',
        'log_mod_id',
        'log_new_value',
        'log_old_value',
        'log_ssp_revision',
        'log_date',
    ];
    public $timestamps = false;
}
