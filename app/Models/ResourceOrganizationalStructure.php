<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceOrganizationalStructure extends Model
{
    use HasFactory;
    protected $table = 'tbl_ict_structure';
    protected $primaryKey = 'resource_ict_struct_id';
    protected $fillable = [
        'exist_ict_diagram',
        'proposed_ict_diagram',
        'placement_ict_diagram',
        'ict_struct_desc',
        'proposed_ict_desc',
        'placement_ict_desc',
    ];
    // public $timestamps = false;
}
