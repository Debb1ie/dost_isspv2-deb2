<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\fundingSourceModel;
use App\Models\itemTypeModel;
use App\Models\LibraryAgencyProfileModal;
use Illuminate\Support\Facades\Validator;
class LibraryController extends Controller
{
    public function partFourPage()
    {
        return Inertia::render('PartFour');
    }

    public function storeAgency(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'agency_code' => ['required'],
            'agency_name' => ['required'],
        ], $messages)->validate();
    
        if (auth()->id()) {
            $user = LibraryAgencyProfileModal::firstOrNew(['agency_id' => $request->agency_id]);
            $user->agency_code = $request->agency_code;
            $user->agency_name = $request->agency_name;
            $user->save();
    
            if ($request->has('delete')) {
                $user->delete();
                return redirect('/part-four')->with('message', 'Successfully deleted.');
            }
            return redirect('/part-four')->with('message', 'Successfully added.');
        }
    }
    public function getAgency(){
        $query = LibraryAgencyProfileModal::get();
        return $query;
    }

    public function storeFunding(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'funding_code' => ['required'],
            'funding_source' => ['required'],
        ], $messages)->validate();
    
        if (auth()->id()) {
            $user = fundingSourceModel::firstOrNew(['funding_source_ID' => $request->funding_source_ID]);
            $user->funding_code = $request->funding_code;
            $user->funding_source = $request->funding_source;
            $user->save();
    
            if ($request->has('delete')) {
                $user->delete();
                return redirect('/part-four')->with('message', 'Successfully deleted.');
            }
            return redirect('/part-four')->with('message', 'Successfully added.');
        }
    }
    
    public function getFundingSource(){
        $query = fundingSourceModel::get();
        return $query;
    }

    public function storeItem(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'item_types' => ['required'],
            'ict_proj_office_prod' => ['required'],
            'co_mooe' => ['required'],
        ], $messages)->validate();
    
        if (auth()->id()) {
            $user = itemTypeModel::firstOrNew(['item_id' => $request->item_id]);
            $user->item_types = $request->item_types;
            $user->ict_proj_office_prod = implode('/ ', $request->ict_proj_office_prod);
            $user->co_mooe = implode('/ ', $request->co_mooe);
            $user->save();
    
            if ($request->has('delete')) {
                $user->delete();
                return redirect('/part-four')->with('message', 'Successfully deleted.');
            }
            return redirect('/part-four')->with('message', 'Successfully added.');
        }
    }

    public function getItem(){
        $query = itemTypeModel::get();
        return $query;
    }
}
