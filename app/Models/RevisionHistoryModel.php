<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevisionHistoryModel extends Model
{
    use HasFactory;
    protected $table = 'tblrevision_history';
    protected $primaryKey = 'rev_id';

    protected $fillable = [
        'rev_ssp_id',
        'rev_no',
        'rev_date',
    ];

    public $timestamps = false;
}
