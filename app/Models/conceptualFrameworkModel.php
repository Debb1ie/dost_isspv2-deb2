<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class conceptualFrameworkModel extends Model
{
    use HasFactory;
    protected $table = 'conceptual_framework_diagram';
    protected $primaryKey = 'con_frame_diagram_id';
    protected $fillable = [
        'conceptual_diagram',
    ];
    public $timestamps = false;
}
