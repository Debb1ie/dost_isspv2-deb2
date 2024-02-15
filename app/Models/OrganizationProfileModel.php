<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationProfileModel extends Model
{
    use HasFactory;
    protected $table = 'organizational_profile';
    protected $primaryKey = 'org_id';
    protected $fillable = [
        'legal_basis',
        'function_prof',
        'functional_interaface',
        'mission',
        'vission',
    ];
}
