<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternalICTModel extends Model
{
    use HasFactory;
    protected $table = 'internal_ict';
    protected $primaryKey = 'internal_ictID	';
    protected $fillable = [
        'internal_name',
        'internal_objectives',
        'internal_from',
        'internal_to',
        'funding_source_ID',
    ];
    public $timestamps = false;
}
