<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternalDeliverablesModel extends Model
{
    use HasFactory;
    protected $table = 'internal_ict_deliverables';
    protected $primaryKey = 'deliverables_id	';
    protected $fillable = [
        'deliverables',
        'internal_ictID',
    ];
    public $timestamps = false;
}
