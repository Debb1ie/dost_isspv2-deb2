<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class frontlineServicesModel extends Model
{
    use HasFactory;
    protected $table = 'frontline_services';
    protected $primaryKey = 'serviceID';
    protected $fillable = [
        'serviceTitle',
        'serviceDescription',
    ];
    public $timestamps = false;
}
