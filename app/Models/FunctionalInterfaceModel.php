<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FunctionalInterfaceModel extends Model
{
    use HasFactory;
    protected $table = 'functional_interface';
    protected $primaryKey = 'chart_id';
    protected $fillable = [
        'chart_name'
    ];
    public $timestamps = false;
}
