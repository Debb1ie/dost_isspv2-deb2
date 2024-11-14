<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgencyProfileModel extends Model
{
    use HasFactory;

    protected $table = 'tbldost_agencies';

    protected $fillable = [
        'agn_id',
        'agn_code',
        'agn_name',
        'agn_head_fname',
        'agn_head_mi',
        'agn_head_lname',
        'agn_head_sfx',
        'agn_cntct_fname',
        'agn_cntct_mi',
        'agn_cntct_lname',
        'agn_cntct_sfx',
        'agn_cntct_num',
        'agn_cntct_email',
        'agn_website',
        'agn_group',
        'agn_isp_fname',
        'agn_isp_mi',
        'agn_isp_lname',
        'agn_isp_sfx',
        'agn_isp_position',
        'agn_isp_office',
        'agn_isp_email',
        'agn_isp_contact',
        'agn_plantilla',
        'agn_regional',
        'agn_provincial',
        'agn_other_offices',
        'agn_logo',
        'agn_dt_added',
        'agn_isActive'
    ];

    protected $primaryKey = 'agn_id';

    public $timestamps = false;
}