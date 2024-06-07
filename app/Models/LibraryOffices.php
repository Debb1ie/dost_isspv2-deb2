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
        'ofc_code',
        'ofc_name',
    ];
    public $timestamps = false;
}
