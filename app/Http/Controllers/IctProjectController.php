<?php
namespace App\Http\Controllers;

use App\Models\deliverablesModel;
use App\Models\ICT_StructureModal;
use App\Models\InternalICTModel;
use App\Models\crossAgencyModel;
use App\Models\PmfModel;
use App\Models\crossAgencyDeliverables;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
class IctProjectController extends Controller
{
    public function partThreePage()
    {
        return Inertia::render('PartThree');
    }

    public function storeICTStruct(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'exist_ict' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'proposed_ict' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'placement_ict' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new ICT_StructureModal();
            $user->exist_ict = $request->file('exist_ict')->getClientOriginalName();
            $user->proposed_ict = $request->file('proposed_ict')->getClientOriginalName();
            $user->placement_ict = $request->file('placement_ict')->getClientOriginalName();
            $user->save();
            return redirect('/part-three')->with('message', 'Successfully added.');
        }
    }
    
    public function storeInternalICT(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'internal_name' => ['required'],
            'internal_objectives' => ['required'],
            'internal_from' => ['required'],
            'internal_to' => ['required'],
            'funding_source_ID' => ['required'],
        ], $messages)->validate();

        if (auth()->id()) {
            $user = InternalICTModel::firstOrNew(['internal_ictID' => $request->internal_ictID]);
            $user->internal_name = $request->internal_name;
            $user->internal_objectives = $request->internal_objectives;
            $user->internal_from = $request->internal_from;
            $user->internal_to = $request->internal_to;
            $user->funding_source_ID = $request ->funding_source_ID;
            $user->save();

            if($request->has('delete')){
                $user = InternalICTModel::where(['internal_ictID' => $request->internal_ictID]);
                $user->delete();
                return redirect('/part-three')->with('delete', 'Data deleted successfully.');
            }
        }
        
    }

    public function storeDeliverablesICT(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
    
        $internalICT = InternalICTModel::orderBy('internal_ictID', 'desc')->first(); // Get the highest id from InternalICTModel
    
        foreach ($request->setup as $key => $deliverables) {
            $validator = Validator::make($deliverables, [
                'deliverables' => ['required'],
            ], $messages);
    
            if ($validator->fails()) {
                // Handle the validation errors here, such as returning an error response or redirecting back with errors.
                return back()->withErrors($validator)->withInput();
            }
    
            $deliverable = deliverablesModel::updateOrCreate(
                ['internal_ictID' => $internalICT->internal_ictID],
                [
                    'deliverables' => $deliverables['deliverables'],
                    'internal_ictID' => $internalICT->internal_ictID, // Set the foreign key to the highest id of internal_ict
                ]
            );

            if($request->has('delete')){
                $deliverable = deliverablesModel::where(['internal_ictID' => $internalICT->internal_ict_ID]);
                $deliverable->delete();
            }
            $showMessage = $request->has('updates') ? 'Successfully updated.' : 'Successfully added.';
            return redirect('/part-three')->with('message', $showMessage);
        }
    }

    public function getInternal()
        {
            try {
                $query = InternalICTModel::join('internal_ict_deliverables', 'internal_ict_deliverables.internal_ictID', '=', 'internal_ict.internal_ictID')    
                ->get();
                return $query;
            } catch (\Exception $e) {
                // Display the error message
                return $e->getMessage();
            }
    }
    
    public function storeCrossAgency(Request $request)
    {
        
        if($request->has('delete')){
            $user = crossAgencyModel::where(['cross_name' => $request['cross_name']]);
            $user->delete();
            return redirect('/part-three')->with('delete', 'Data deleted successfully!');
        }
        else{
            
            $messages = [
                'required' => 'This field is required.',
            ];
            Validator::make($request->all(), [
                'cross_name' => ['required'],
                'cross_objectives' => ['required'],
                'cross_from' => ['required'],
                'cross_to' => ['required'],
                'cross_lead' => ['required'],
                'cross_implementing' => ['required'],
                'funding_source_ID' => ['required'],
            ], $messages)->validate();

            if(auth()->id()) {
                $user = new crossAgencyModel();
                $user->cross_name = $request->cross_name;
                $user->cross_objectives = $request->cross_objectives;
                $user->cross_from = $request->cross_from;
                $user->cross_to = $request->cross_to;
                $user->cross_lead = $request->cross_lead;
                $user->cross_implementing = $request->cross_implementing;
                $user->funding_source_ID = $request ->funding_source_ID;
                $user->save();
                return redirect('/part-three')->with('message', 'Successfully added.');
            }
        }
        
    }

    public function storeAgencyDeliverables(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
    
        $crossAgency = crossAgencyModel::orderBy('cross_agency_ID', 'desc')->first(); // Get the highest id from InternalICTModel
    
        foreach ($request->setup as $key => $deliverables) {
            $validator = Validator::make($deliverables, [
                'deliverables' => ['required'],
            ], $messages);
    
            if ($validator->fails()) {
                // Handle the validation errors here, such as returning an error response or redirecting back with errors.
                return back()->withErrors($validator)->withInput();
            }
    
            $deliverable = new crossAgencyDeliverables();
            $deliverable->cross_deliverables = $deliverables['deliverables'];
            $deliverable->cross_agency_ID = $crossAgency->cross_agency_ID; // Set the foreign key to the highest id of internal_ict
            $deliverable->save();
        }
    }

    public function getPmf()
    {
        $query = PmfModel::orderBy('hierarchy_targeted', 'asc')->get();
        return $query;
    }

    public function storePmf(Request $request)
    {

        if ($request->has('delete')) {
            $user = PmfModel::where(['pmf_id' => $request['pmf_id']]);
            $user->delete();
            return redirect('/part-three')->with('message', 'Successfully deleted.');
        }else{
            $messages = [
                'required' => 'This field is required.',
            ];

            $rules = [
                'hierarchy_targeted' => ['required'],
                'ovi' => ['required'],
                'baseline_data' => ['required'],
                'targets' => ['required'],
                'data_collection_method' => ['required'],
                'res_collect_data' => ['required'],
            ];

            if (!$request->has('delete')){
                Validator::make($request->all(), $rules, $messages)->validate();
            }

            if (auth()->id()) {

                foreach($request['hierarchy_targeted'] as $index => $h_t){
                    $user = PmfModel::firstOrNew(['pmf_id' => $request['pmf_id']]);
                    $user->hierarchy_targeted = $h_t['hierarchy_targeted'];
                    $user->ovi = $request['ovi'][$index]['ovi'];
                    $user->baseline_data = $request['baseline_data'][$index]['baseline_data'];
                    $user->targets = $request['targets'][$index]['targets'];
                    $user->data_collection_method = $request['data_collection_method'][$index]['data_collection_method'];
                    $user->res_collect_data = $request['res_collect_data'][$index]['res_collect_data'];
                    $user->save();
                }
            
                return redirect('/part-three')->with('message', 'Successfully added or updated.');
            }
        }
    }

    public function getCrossAgency()
        {
            try {
                $query = crossAgencyModel::join('cross_deliverables', 'cross_deliverables.cross_agency_ID', '=', 'cross_agency.cross_agency_ID')    
                ->get();
                return $query;
            } catch (\Exception $e) {
                // Display the error message
                return $e->getMessage();
            }
    }
}
