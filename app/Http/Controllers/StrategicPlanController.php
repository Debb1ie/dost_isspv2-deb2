<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Models\CurrentAnnualIctBudgetModel;

class StrategicPlanController extends Controller
{
    public function index()
    {
        $get_strat = DB::table('tblissps AS isp')
            ->join('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
            ->where('isp.ssp_agn_id', auth()->user()->usr_agn_id)
            ->select('isp.ssp_id AS strategy_ssp_id', 'isp.*', 'diagram.*')
            ->first();

        if (!$get_strat) {
            return Inertia::render('StrategicPlan', ['get_strat' => null, 'get_funds' => []]);
        }

        $get_funds = CurrentAnnualIctBudgetModel::where('fnd_ssp_id', $get_strat->strategy_ssp_id)->get();

        return Inertia::render('StrategicPlan', ['get_strat' => $get_strat, 'get_funds' => $get_funds]);
    }

    public function getStrategicConcerns($id)
    {
        $get_ict_use = DB::table('tblissps AS isp')
            ->join('tblagency_mfos AS mfo', 'isp.ssp_id', '=', 'mfo.mfo_ssp_id')
            ->join('tblagency_mfo_operations AS ops', 'ops.ops_mfo_id', '=', 'mfo.mfo_id')
            ->join('tblagency_mfo_concerns AS con', 'con.con_ops_id', '=', 'ops.ops_id')
            ->join('tblagency_mfo_ict_uses AS use', 'use.use_con_id', '=', 'con.con_id')
            ->where('isp.ssp_id', $id)
            ->orderBy('mfo.mfo_desc', 'ASC')->get();

        return $get_ict_use;
    }
}
