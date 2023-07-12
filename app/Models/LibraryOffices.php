<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryOffices extends Model
{
    use HasFactory;
    protected $table = 'tbl_library_offices';
    protected $primaryKey = 'off_id';
    protected $fillable = [
        'offc_code',
        'offc_name',
    ];
    public $timestamps = false;
}
