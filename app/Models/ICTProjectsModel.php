<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ICTProjectsModel extends Model
{
    use HasFactory;

    protected $table = 'tblict_projects';
    protected $primaryKey = 'prj_id';
    protected $fillable = [
        'prj_agn_id',
        'prj_name',
        'prj_rank',
        'prj_objectives',
        'prj_yr_start',
        'prj_yr_end',
        'prj_deliverables',
        'prj_lead_agn_id',
        'prj_implmnt_agncy',
        'prj_category',
    ];
    public $timestamps = true;

    /**
     * Calculate and update ranks for all projects in a category
     */
    public static function updateRanks($category, $agencyId)
    {
        // Get projects ordered by creation date (oldest first) for specific agency and category
        $projects = self::where('prj_category', $category)
            ->where('prj_agn_id', $agencyId)
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Update ranks starting from 1
        $rank = 1;
        foreach ($projects as $project) {
            $project->prj_rank = $rank++;
            $project->save();
        }
    }

    /**
     * Calculate rank for a new project
     */
    public static function calculateRank($category, $agencyId)
    {
        // Get the count of existing projects in the same category and agency
        return self::where('prj_category', $category)
            ->where('prj_agn_id', $agencyId)
            ->count() + 1;
    }
}
