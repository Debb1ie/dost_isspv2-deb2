<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\fundingSourceModel;
use Illuminate\Support\Facades\Validator;
class LibraryController extends Controller
{
    public function partFourPage()
    {
        return Inertia::render('PartFour');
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
            $user = fundingSourceModel::firstOrNew(['funding_source_ID' =>  $request->funding_source_ID]);
            $user->funding_code = $request->funding_code;
            $user->funding_source = $request->funding_source;
            $user->save();
            return redirect('/part-four')->with('message', 'Successfully added.');
        }
    }
    public function getFundingSource(){
        $query = fundingSourceModel::get();
        return $query;
    }

    public function updateFunding(Request $request)
    {
        Validator::make($request->all(), [
            'funding_code' => ['required'],
            'funding_source' => ['required'],
        ])->validate();
        
        if (auth()->id()) {
            $user = fundingSourceModel::find($request->funding_source_ID);
            $user->funding_code = $request->funding_code;
            $user->funding_source = $request->funding_source;
            $user->update();
            return redirect()->back()
                ->with('message', 'Brand Updated Successfully.');
        }
    }
}
