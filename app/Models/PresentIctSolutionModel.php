<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresentIctSolutionModel extends Model
{
    use HasFactory;
    protected $table = 'annual_budget';
    protected $primaryKey = 'annual_budgetID';
    protected $fillable = [
        'current_annual_budget',
        'other_source_fund',
    ];
}
