<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ISPlannerModel extends Model
{
    use HasFactory;
    protected $table = 'is_planner';
    protected $primaryKey = 'is_planner_id';
    protected $fillable = [
        'nameIsPlanner',
        'emailAdd',
        'plantillaPosition',
        'contactNum',
    ];
    public $timestamps = false;
}
