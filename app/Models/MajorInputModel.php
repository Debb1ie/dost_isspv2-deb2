<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MajorInputModel extends Model
{
    use HasFactory;
    protected $table = 'major_final_input';
    protected $primaryKey = 'majorInputID';
    protected $fillable = [
        'majorDescription',
    ];
    public $timestamps = false;
}
