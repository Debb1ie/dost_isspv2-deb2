<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class itemTypeModel extends Model
{
    use HasFactory;
    protected $table = 'item_type';
    protected $primaryKey = 'item_id';
    protected $fillable = [
        'item_types',
        'ict_proj_office_prod',
        'co_mooe',
    ];
    public $timestamps = false;
}
