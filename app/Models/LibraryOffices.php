<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryOffices extends Model
{
    use HasFactory;
    protected $table = 'tbldost_agency_offices';
    protected $primaryKey = 'ofc_id';
    protected $fillable = [
        'ofc_agn_id',
        'ofc_code',
        'ofc_name',
        'ofc_head_fname',
        'ofc_head_mi',
        'ofc_head_lname',
        'ofc_head_sfx',
        'ofc_ofc_id',
        'ofc_function'
    ];
    public $timestamps = false;
}
