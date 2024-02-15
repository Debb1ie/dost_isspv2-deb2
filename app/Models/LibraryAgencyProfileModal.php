<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryAgencyProfileModal extends Model
{
    use HasFactory;
    protected $table = 'library_agency';
    protected $primaryKey = 'agency_id';
    protected $fillable = [
        'agency_code',
        'agency_name',
    ];
    public $timestamps = false;
}
