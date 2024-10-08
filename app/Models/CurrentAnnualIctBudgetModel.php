<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrentAnnualICTBudgetModel extends Model
{
    use HasFactory;

    protected $table = 'tblagency_fund_sources';

    protected $fillable = [
        'fnd_ssp_id',
        'fnd_time',
        'fnd_source',
        'fnd_amount',
        'fnd_version',
    ];

    protected $primaryKey = 'fnd_ssp_id';

    public $timestamps = false;

    /**
     * Override parent method to enable timestamps for specific operations.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Disable timestamps for this operation
            $model->timestamps = false;
        });

        static::created(function ($model) {
            // Re-enable timestamps after the operation
            $model->timestamps = true;
        });
    }
}
