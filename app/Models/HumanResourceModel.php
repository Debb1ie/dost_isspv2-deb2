<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HumanResourceModel extends Model
{
    use HasFactory;

    protected $table = 'tblissps';

    protected $fillable = [
        'ssp_id',
        'ssp_cyc_id',
        'ssp_agn_id',
        'ssp_prmnt_male',
        'ssp_prmnt_female',
        'ssp_cos_male',
        'ssp_cos_female',
        'ssp_nprmnt_male',
        'ssp_nprmnt_female',
    ];

    protected $primaryKey = 'ssp_id';

    public $timestamps = false;
}
