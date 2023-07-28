<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class informationSystemModel extends Model
{
    use HasFactory;
    protected $table = 'information_system';
    protected $primaryKey = 'information_system_id';
    protected $fillable = [
        'name_info_system',
        'name_sub_system',
        'description',
        'status',
        'dev_strategy',
        'com_scheme',
        'internal_user',
        'external_user',
        'owners',
    ];
    public $timestamps = false;
}
