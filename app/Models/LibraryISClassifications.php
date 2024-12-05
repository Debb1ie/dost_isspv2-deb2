<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryISClassifications extends Model
{
    use HasFactory;
    protected $table = 'tbl_library_is_classifications';
    protected $primaryKey = 'cls_id';
    protected $fillable = [
        'cls_desc',
        'cls_datetime',
    ];
    public $timestamps = false;
}
