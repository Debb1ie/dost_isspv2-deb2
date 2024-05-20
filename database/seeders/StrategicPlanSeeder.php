<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StrategicPlanSeeder extends Seeder
{
    public function run()
    {
        DB::table('tblissps')->insert([
            'ssp_id' => 1,
            'ssp_agn_id' => 1,
            'ssp_date' => now(),
            'ssp_prmnt_male' => 10,
            'ssp_prmnt_female' => 12,
            'ssp_cos_male' => 8,
            'ssp_cos_female' => 9,
            'ssp_nprmnt_male' => 6,
            'ssp_nprmnt_female' => 7
        ]);


        DB::table('tblissp_diagrams')->insert([
            'ssp_id' => 1,
            'ssp_mssn_critical' => 'Mission Critical',
            'ssp_ofc_automation' => 'Office Automation',
            'ssp_web_presence' => 'Web Presence',
            'ssp_isdiagram' => 'IS Diagram',
            'ssp_ntwrklayout' => 'Network Layout',
            'ssp_ict_orgchart' => 'ICT Org Chart',
            'ssp_ict_orgplcmnt' => 'ICT Org Placement'
        ]);

        DB::table('tblagency_mfos')->insert([
            'mfo_id' => 1,
            'mfo_ssp_id' => 1,
            'mfo_desc' => 'Example MFO Description'
        ]);

        DB::table('tblagency_mfo_operations')->insert([
            'ops_id' => 1,
            'ops_mfo_id' => 1,
            'ops_desc' => 'Example Operation Description'
        ]);

        DB::table('tblagency_mfo_concerns')->insert([
            'con_id' => 1,
            'con_ops_id' => 1,
            'con_desc' => 'Example Concern Description'
        ]);

        DB::table('tblagency_mfo_ict_uses')->insert([
            'use_id' => 1,
            'use_con_id' => 1,
            'use_desc' => 'Example ICT Use Description'
        ]);
    }
}
