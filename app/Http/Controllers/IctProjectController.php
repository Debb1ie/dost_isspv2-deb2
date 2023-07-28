<?php
namespace App\Http\Controllers;

use App\Models\deliverablesModel;
use App\Models\ICT_StructureModal;
use App\Models\InternalICTModel;
use App\Models\crossAgencyModel;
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
            $user = new InternalICTModel();
            $user->internal_name = $request->internal_name;
            $user->internal_objectives = $request->internal_objectives;
            $user->internal_from = $request->internal_from;
            $user->internal_to = $request->internal_to;
            $user->funding_source_ID = $request ->funding_source_ID;
            $user->save();
            return redirect('/part-three')->with('message', 'Successfully added.');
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
    
            $deliverable = new DeliverablesModel();
            $deliverable->deliverables = $deliverables['deliverables'];
            $deliverable->internal_ictID = $internalICT->internal_ictID; // Set the foreign key to the highest id of internal_ict
            $deliverable->save();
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
    
            if (auth()->id()) {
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
