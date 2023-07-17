<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryOfficesUsers extends Model
{
    use HasFactory;
    protected $table = 'tbl_library_office_users';
    protected $primaryKey = 'offc_user_id';
    protected $fillable = [
        'off_id',
        'access_lvl',
        'designation',
        'fn_name',
        'md_name',
        'ln_name',
        'sx_name',
        'contact_no',
        'username',
        'email',
        'password',
    ];
    
}
