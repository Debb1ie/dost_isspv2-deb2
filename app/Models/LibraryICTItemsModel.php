<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryICTItemsModel extends Model
{
    use HasFactory;
    protected $table = 'tbl_library_ict_items';
    protected $primaryKey = 'ict_id';
    protected $fillable = [
        'ict_item_name',
        'ict_item_group',
        'created_at',
        'updated_at',
    ];
    public $timestamps = false;
}
