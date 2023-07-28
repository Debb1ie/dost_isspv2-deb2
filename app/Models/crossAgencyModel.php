<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class crossAgencyModel extends Model
{
    use HasFactory;
    protected $table = 'cross_agency';
    protected $primaryKey = 'cross_agency_ID';
    protected $fillable = [
        'cross_name',
        'cross_objectives',
        'cross_from',
        'cross_to',
        'cross_lead',
        'cross_implementing',
        'funding_source_ID',
    ];
    public $timestamps = false;
}
