<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\fundingSourceModel;
use App\Models\itemTypeModel;
use App\Models\AgencyProfileModel;
use App\Models\User;
use App\Models\LibraryOffices;
use App\Models\LibraryOfficesUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LibraryController extends Controller
{
    public function libraryPage()
    {
        return Inertia::render('LibraryPage');
    }

    //Fetch Funding Source List
    public function getFundingSource()
    {
        // $query = ::get();
        // return $query;
    }

    // public function storeAgency(Request $request)
    // {
    //     $messages = [
    //         'required' => 'This field is required.',
    //     ];
    //     Validator::make($request->all(), [
    //         'agency_code' => ['required'],
    //         'agency_name' => ['required'],
    //     ], $messages)->validate();

    //     if (auth()->id()) {
    //         $user = LibraryAgencyProfileModal::firstOrNew(['agency_id' => $request->agency_id]);
    //         $user->agency_code = $request->agency_code;
    //         $user->agency_name = $request->agency_name;
    //         $user->save();

    //         if ($request->has('delete')) {
    //             $user->delete();
    //             return redirect('/part-four')->with('message', 'Successfully deleted.');
    //         }
    //         return redirect('/part-four')->with('message', 'Successfully added.');
    //     }
    // }

    // public function getAgency()
    // {
    //     $query = LibraryAgencyProfileModal::get();
    //     return $query;
    // }



    public function storeOffices(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'offc_code' => ['required'],
            'offc_name' => ['required'],
        ], $messages)->validate();

        if (auth()->id()) {

            $user = LibraryOffices::firstOrNew(['off_id' => $request->off_id]);
            $user->offc_code = $request->offc_code;
            $user->offc_name = $request->offc_name;
            $user->save();

            if ($request->has('delete')) {
                $user->delete();
                $deleteMsg = 'Data deleted successfully.';
                return redirect('/part-six')->with('delete', $deleteMsg);
            }
            $showMessage = $request->has('updates') ? 'Successfully updated.' : 'Successfully added.';
            return redirect('/part-six')->with('message', $showMessage);
        }
    }

    public function getOffice()
    {
        $query = LibraryOffices::get();
        return $query;
    }

    public function storeOfficeUsers(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'off_id' => ['required'],
            'access_lvl' => ['required'],
            'designation' => ['required'],
            'fn_name' => ['required'],
            // 'md_name' => ['required'],
            'ln_name' => ['required'],
            // 'sx_name' => ['required'],
            'email' => ['required'],
            'password' => ['required'],
        ], $messages)->validate();

        if (auth()->id()) {

            $user = LibraryOfficesUsers::firstOrNew(['offc_user_id' => $request->offc_user_id]);

            $user->off_id = $request->off_id;
            $user->access_lvl = $request->access_lvl;
            $user->designation = $request->designation;
            $user->fn_name = $request->fn_name;
            $user->md_name = $request->md_name;
            $user->ln_name = $request->ln_name;
            $user->sx_name = $request->sx_name;
            $user->username = $request->username;
            $user->contact_no = $request->contact_no;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->save();

            if ($request->has('delete')) {
                $user->delete();
                return redirect('/part-six')->with('message', 'Successfully deleted.');
            }
            return redirect('/part-six')->with('message', 'Successfully added.');
        }
    }

    public function getOfficeUsers()
    {

        $query = User::join('tbldost_agencies', 'tblusers.usr_agn_id', '=', 'tbldost_agencies.agn_id')->join('tbluser_roles', 'tblusers.usr_level', '=', 'tbluser_roles.role_id')
            ->get();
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

    public function getItem()
    {
        $query = itemTypeModel::get();
        return $query;
    }
}
