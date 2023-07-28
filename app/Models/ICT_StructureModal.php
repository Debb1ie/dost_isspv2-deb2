<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ICT_StructureModal extends Model
{
    use HasFactory;
    protected $table = 'ict_structure';
    protected $primaryKey = 'ict_structure_id';
    protected $fillable = [
        'exist_ict',
        'proposed_ict',
        'placement_ict',
    ];
    public $timestamps = false;
}
