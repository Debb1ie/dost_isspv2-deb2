<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class fundingSourceModel extends Model
{
    use HasFactory;
    protected $table = 'tblagency_fund_sources';
    protected $primaryKey = 'fnd_ssp_id ';
    protected $fillable = [
        'fnd_time',
        'fnd_source',
        'fnd_amount',
    ];
    public $timestamps = false;
}
