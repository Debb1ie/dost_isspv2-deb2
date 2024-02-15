<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StratConcernModel extends Model
{
    use HasFactory;
    protected $table = 'strat_concern';
    protected $primaryKey = 'strat_concern_id ';
    protected $fillable = [
        'major_final_input',
        'description',
        'strat_concern_type',
    ];

    public $timestamps = false;

}
