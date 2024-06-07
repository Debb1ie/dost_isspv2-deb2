<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryICTItemsModel extends Model
{
    use HasFactory;
    protected $table = 'tblobject_items';
    protected $primaryKey = 'itm_id';
    protected $fillable = [
        'itm_name',
        'itm_desc',
        'itm_cost',
        'itm_cost_date',
        'itm_unit',
        'itm_cat_id',
        'itm_itm_id',
    ];
    public $timestamps = false;
}
