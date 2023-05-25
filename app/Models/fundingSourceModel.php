<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class fundingSourceModel extends Model
{
    use HasFactory;
    protected $table = 'funding_source';
    protected $primaryKey = 'funding_source_ID';
    protected $fillable = [
        'funding_code',
        'funding_source',
    ];
    public $timestamps = false;
}
