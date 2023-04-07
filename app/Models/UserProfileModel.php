<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfileModel extends Model
{
    use HasFactory;
    protected $table = 'tbluser_profile';
    protected $primaryKey = 'usr_id';
}
