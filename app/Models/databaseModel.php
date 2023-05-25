<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class databaseModel extends Model
{
    use HasFactory;
    protected $table = 'is_strategy_database';
    protected $primaryKey = 'databaseID';
    protected $fillable = [
        'dbname',
        'status',
        'info_system_serve',
        'data_archiving',
        'users',
        'owner',
    ];
    public $timestamps = false;
}
