<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryICTItemGroupsModel extends Model
{
    use HasFactory;
    protected $table = 'tbl_library_ict_item_group';
    protected $primaryKey = 'ict_group_id';
    protected $fillable = [
        'ict_group_name',
        'created_at',
        'updated_at',
    ];
    public $timestamps = false;
}
