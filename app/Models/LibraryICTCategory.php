<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryICTCategory extends Model
{
    use HasFactory;
    protected $table = 'tbl_library_item_category';
    protected $primaryKey = 'cat_id';
    protected $fillable = [
        'cat_name',
        'cat_datetime',
    ];
    public $timestamps = false;
}
