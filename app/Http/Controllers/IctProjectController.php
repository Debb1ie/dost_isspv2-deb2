<?php

namespace App\Http\Controllers;
use App\Models\ICT_StructureModal;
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
}
