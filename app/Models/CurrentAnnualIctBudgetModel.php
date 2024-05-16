<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrentAnnualIctBudgetModel extends Model
{
    use HasFactory;

    protected $table = 'tblagency_fund_sources';

    protected $fillable = [
        'fnd_ssp_id',
        'fnd_time',
        'fnd_source',
        'fnd_amount',
    ];

    protected $primaryKey = 'fnd_ssp_id';

    public $timestamps = false;
}
