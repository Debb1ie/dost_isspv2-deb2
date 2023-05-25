<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationStructureModel extends Model
{
    use HasFactory;
    protected $table = 'organizational_structure';
    protected $primaryKey = 'org_structure_id';
    protected $fillable = [
        'numEmployees',
        'orgChart',
    ];
    public $timestamps = false;
}
