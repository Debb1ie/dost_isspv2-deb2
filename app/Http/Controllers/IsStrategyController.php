<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\conceptualFrameworkModel;
use App\Models\conceptualNetworkModel;
use Illuminate\Support\Facades\Validator;

class IsStrategyController extends Controller
{
    public function index()
    {
        return Inertia::render('PartTwo');
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'conceptual_diagram' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new conceptualFrameworkModel();
            $user->conceptual_diagram = $request->file('conceptual_diagram')->getClientOriginalName();
            $user->save();
            return redirect('/part-two')->with('message', 'Successfully added.');
        }
    }

    public function storeNetwork(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'network_layout' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new conceptualNetworkModel();
            $user->network_layout = $request->file('network_layout')->getClientOriginalName();
            $user->save();
            return redirect('/part-two')->with('message', 'Successfully added.');
        }
    }
}
