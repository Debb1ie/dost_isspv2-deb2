<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryFundingSource extends Model
{
    use HasFactory;
    protected $table = 'tbl_library_funding_source';
    protected $primaryKey = 'fnd_id';
    protected $fillable = [
        'fnd_code',
        'fnd_name',
        'fnd_datetime',
    ];
    public $timestamps = false;
}
