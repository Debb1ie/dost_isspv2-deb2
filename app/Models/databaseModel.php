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
        'description',
        'data_archiving',
        'information_id',
    ];
    public $timestamps = false;
}
