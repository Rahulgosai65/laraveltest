<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::orderBy('created_at', 'desc')->paginate(10);
        
        return Inertia::render('Countries/Index', [
            'countries' => $countries
        ]);
    }

    public function create()
    {
        return Inertia::render('Countries/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'country' => 'required|string|max:255|unique:countries'
        ]);

        Country::create([
            'country' => $request->country,
            'created_by' => auth()->user()->name ?? 'System',
            'modified_by' => auth()->user()->name ?? 'System'
        ]);

        return redirect()->route('countries.index')->with('success', 'Country created successfully');
    }

    public function edit(Country $country)
    {
        return Inertia::render('Countries/Edit', [
            'country' => $country
        ]);
    }

    public function update(Request $request, Country $country)
    {
        $request->validate([
            'country' => 'required|string|max:255|unique:countries,country,' . $country->id
        ]);

        $country->update([
            'country' => $request->country,
            'modified_by' => auth()->user()->name ?? 'System'
        ]);

        return redirect()->route('countries.index')->with('success', 'Country updated successfully');
    }

    public function destroy(Country $country)
    {
        $country->delete();
        return redirect()->route('countries.index')->with('success', 'Country deleted successfully');
    }
}