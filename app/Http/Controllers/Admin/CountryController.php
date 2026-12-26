<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::orderBy('order')->get();
        return view('admin.countries.index', compact('countries'));
    }

    public function create()
    {
        return view('admin.countries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:2|unique:countries,code',
            'phone_code' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);

        Country::create([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'phone_code' => $request->phone_code ? '+' . ltrim($request->phone_code, '+') : null,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'order' => $request->order ?? 0
        ]);

        return redirect()->route('countries.index')->with('success', 'Country added successfully.');
    }

    public function edit($id)
    {
        $country = Country::findOrFail($id);
        return view('admin.countries.edit', compact('country'));
    }

    public function update(Request $request, $id)
    {
        $country = Country::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:2|unique:countries,code,' . $id,
            'phone_code' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);

        $country->update([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'phone_code' => $request->phone_code ? '+' . ltrim($request->phone_code, '+') : null,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'order' => $request->order ?? 0
        ]);

        return redirect()->route('countries.index')->with('success', 'Country updated successfully.');
    }

    public function destroy($id)
    {
        $country = Country::findOrFail($id);
        $country->delete();
        return redirect()->route('countries.index')->with('success', 'Country deleted successfully.');
    }
}