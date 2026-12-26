<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $query = City::with('country');
        
        // Country filter
        if ($request->has('country') && $request->country) {
            $query->where('country_id', $request->country);
        }
        
        $cities = $query->orderBy('country_id')->orderBy('order')->orderBy('name')->get();
        $countries = Country::where('is_active', 1)->orderBy('name')->get();
        return view('admin.cities.index', compact('cities', 'countries'));
    }

    public function create()
    {
        $countries = Country::where('is_active', 1)->orderBy('name')->get();
        return view('admin.cities.create', compact('countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);

        City::create([
            'country_id' => $request->country_id,
            'name' => $request->name,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'order' => $request->order ?? 0
        ]);

        return redirect()->route('cities.index')->with('success', 'City added successfully.');
    }

    public function edit($id)
    {
        $city = City::findOrFail($id);
        $countries = Country::where('is_active', 1)->orderBy('name')->get();
        return view('admin.cities.edit', compact('city', 'countries'));
    }

    public function update(Request $request, $id)
    {
        $city = City::findOrFail($id);
        
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);

        $city->update([
            'country_id' => $request->country_id,
            'name' => $request->name,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'order' => $request->order ?? 0
        ]);

        return redirect()->route('cities.index')->with('success', 'City updated successfully.');
    }

    public function destroy($id)
    {
        $city = City::findOrFail($id);
        $city->delete();
       return redirect()->route('cities.index')->with('success', 'City deleted successfully.');
    }
    public function getByCountry($countryId)
{
    $cities = City::where('country_id', $countryId)
                   ->where('is_active', 1)
                   ->orderBy('order')
                   ->orderBy('name')
                   ->get(['id', 'name']);
    
    return response()->json($cities);
}
}