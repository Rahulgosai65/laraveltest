<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\Country;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StateController extends Controller
{
    public function index()
    {
        $states = State::with('country')->orderBy('created_at', 'desc')->paginate(10);
        
        return Inertia::render('States/Index', [
            'states' => $states
        ]);
    }

    public function create()
    {
        $countries = Country::orderBy('country')->get();
        
        return Inertia::render('States/Create', [
            'countries' => $countries
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'state' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id'
        ];

        $country = Country::find($request->country_id);
        if ($country && $country->country === 'India') {
            $rules['state_code'] = 'required|integer|unique:states,state_code,NULL,id,country_id,' . $request->country_id;
        }

        $request->validate($rules);

        State::create([
            'state' => $request->state,
            'state_code' => $country && $country->country === 'India' ? $request->state_code : null,
            'country_id' => $request->country_id,
            'created_by' => auth()->user()->name ?? 'System',
            'modified_by' => auth()->user()->name ?? 'System'
        ]);

        return redirect()->route('states.index')->with('success', 'State created successfully');
    }

    public function edit(State $state)
    {
        $countries = Country::orderBy('country')->get();
        
        return Inertia::render('States/Edit', [
            'state' => $state->load('country'),
            'countries' => $countries
        ]);
    }

    public function update(Request $request, State $state)
    {
        $rules = [
            'state' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id'
        ];

        $country = Country::find($request->country_id);
        if ($country && $country->country === 'India') {
            $rules['state_code'] = 'required|integer|unique:states,state_code,' . $state->id . ',id,country_id,' . $request->country_id;
        }

        $request->validate($rules);

        $state->update([
            'state' => $request->state,
            'state_code' => $country && $country->country === 'India' ? $request->state_code : null,
            'country_id' => $request->country_id,
            'modified_by' => auth()->user()->name ?? 'System'
        ]);

        return redirect()->route('states.index')->with('success', 'State updated successfully');
    }

    public function destroy(State $state)
    {
        $state->delete();
        return redirect()->route('states.index')->with('success', 'State deleted successfully');
    }
}