<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\AgencyProfileModel;
use App\Models\CurrentAnnualIctBudgetModel;
use App\Models\HumanResourceModel;
use App\Models\StratConcernModel;
use Carbon\Carbon;

class OrgStructureController extends Controller
{
    public function index()
    {
        $get_data1 = AgencyProfileModel::where('agn_id', auth()->user()->usr_agn_id)->first();
    }

    // Saving organizational structure
    public function saveOrgStructure(Request $request)
    {
        try {   
            $messages = [
                'required' => 'This field is required.',
            ];
            $validator = Validator::make($request->all(), [

                'male_filled_up' => 'required',
                'female_filled_up' => 'required',
                'male_contractual' => 'required',
                'female_contractual' => 'required',
                'male_non_permanent' => 'required',
                'female_non_permanent' => 'required',

                'budget_src_fund' => 'required',
                'budget_amount' => 'required',
            ], $messages);
    
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }

            // Access request data
            $data = $request->all();

            if (auth()->id()) {
                // save human resource
                $humanResource = HumanResourceModel::where('ssp_agn_id', auth()->user()->usr_agn_id)->update([
                    'ssp_cyc_id' => '1',
                    'ssp_prmnt_male' => $data['male_filled_up'],
                    'ssp_prmnt_female' => $data['female_filled_up'],
                    'ssp_cos_male' => $data['male_contractual'],
                    'ssp_cos_female' => $data['female_contractual'],
                    'ssp_nprmnt_male' => $data['male_non_permanent'],
                    'ssp_nprmnt_female' => $data['female_non_permanent'],
                ]);

                // save budget data
                $budget = new CurrentAnnualIctBudgetModel();
                $budget->fnd_time = now(); 
                $budget->fnd_source = $data['budget_src_fund'];
                $budget->fnd_amount = $data['budget_amount'];
                $budget->save();

                return redirect('/part-two');
            }
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    public function storeStratConcern(Request $request)
    {
        \Log::info('Request Data: ' . json_encode($request->all()));

        if ($request->has('delete')) {
            // If 'delete' is present, perform delete operation
            $user = StratConcernModel::where(['major_final_input' => $request['major']]);
            $user->delete();
            return redirect('/part-one')->with('delete', 'Data deleted successfully.');
            
        } else {
            $messages = [
                'required' => 'This field is required.',
            ];
            
            Validator::make($request->all(), [
                'major' => ['required'],
                'critical' => ['required', "array", "min:1"],
                'problem' => ['required', "array", "min:1"],
                'intended' => ['required', "array", "min:1"],
            ], $messages)->validate();

            if (auth()->id()) {
                if($request->has('updates')){
                    $existingUser = StratConcernModel::where('major_final_input', $request['major'])->first();
                    if($existingUser){
                        foreach($existingUser as $existingUsers){
                            StratConcernModel::where('major_final_input', $request['major'])->delete();
                        }
                    }
                }
                // Loop through new data and create new records
                foreach ($request['critical'] as $critical) {
                    $user = StratConcernModel::firstOrNew(['strat_concern_id' => $request['strat_concern_id']]);
                    $user->major_final_input = $request['major'];
                    $user->description = $critical['critical'];
                    $user->strat_concern_type = 'critical';
                    $user->save();
                }
            
                foreach ($request['problem'] as $problem) {
                    $user = StratConcernModel::firstOrNew(['strat_concern_id' => $request['strat_concern_id']]);
                    $user->major_final_input = $request['major'];
                    $user->description = $problem['problem'];
                    $user->strat_concern_type = 'problem';
                    $user->save();
                }
            
                foreach ($request['intended'] as $intended) {
                    $user = StratConcernModel::firstOrNew(['strat_concern_id' => $request['strat_concern_id']]);
                    $user->major_final_input = $request['major'];
                    $user->description = $intended['intended'];
                    $user->strat_concern_type = 'intended';
                    $user->save();
                }

                $message = $request->has('updates') ? 'Successfully updated.' : 'Successfully added.';
            
                return redirect('/part-one')->with('message', $message);
            }
        }
    }

    public function getStrategicConcerns()
    {
        $query = StratConcernModel::orderBy('strat_concern_id', 'desc')->get();
        return $query;
    }
}
