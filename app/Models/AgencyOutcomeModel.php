<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgencyOutcomeModel extends Model
{
    use HasFactory;
    protected $table = 'tbldost_org_outcome';
    protected $primaryKey = 'outcome_id';
    protected $fillable = [
        'agn_id',
        'outcome_title',
        'outcome_body',
    ];

    public $timestamps = false;
}
