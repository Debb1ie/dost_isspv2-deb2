<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\ICTProjectsModel;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tblict_projects', function (Blueprint $table) {
            $table->timestamps();
        });

        // Initialize created_at for existing records
        ICTProjectsModel::query()->update([
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Initialize ranks for all categories
        $categories = [1, 2, 4]; // Internal ICT, GIA, GAA
        foreach ($categories as $category) {
            // Get all agencies with projects in this category
            $agencies = ICTProjectsModel::where('prj_category', $category)
                ->distinct('prj_agn_id')
                ->pluck('prj_agn_id');
            
            // Update ranks for each agency
            foreach ($agencies as $agencyId) {
                ICTProjectsModel::updateRanks($category, $agencyId);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tblict_projects', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
