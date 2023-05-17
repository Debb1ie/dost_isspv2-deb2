<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class conceptualNetworkModel extends Model
{
    use HasFactory;
    protected $table = 'conceptual_network_layout';
    protected $primaryKey = 'con_net_layoutID';
    protected $fillable = [
        'network_layout',
    ];
    public $timestamps = false;
}
