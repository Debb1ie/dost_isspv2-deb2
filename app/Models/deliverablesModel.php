<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class deliverablesModel extends Model
{
    use HasFactory;
    protected $table = 'internal_ict_deliverables';
    protected $primaryKey = 'deliverables_id';
    protected $fillable = [
        'deliverables',
        'internal_ictID',
    ];
    
    public $timestamps = false;
    // public function internalICT()
    //     {
    //         return $this->belongsTo(InternalICTModel::class, 'internal_ictID');
    //     }
}
