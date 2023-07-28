<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class crossAgencyDeliverables extends Model
{
    use HasFactory;
    protected $table = 'cross_deliverables';
    protected $primaryKey = 'cross_deliverablesID';
    protected $fillable = [
        'cross_deliverables',
        'cross_agency_ID',
    ];
    
    public $timestamps = false;
    // public function internalICT()
    //     {
    //         return $this->belongsTo(InternalICTModel::class, 'internal_ictID');
    //     }
}
