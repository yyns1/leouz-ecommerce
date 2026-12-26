<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Coupon;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coupons = Coupon::latest()->get();
        return view('admin.coupons.index', compact('coupons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('admin.coupons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
            'code' => 'required|unique:coupons,code', // Aynı koddan olamaz
            'type' => 'required',
            'value' => 'required|numeric',
        ]);

        Coupon::create([
    'code' => $request->code,
    'type' => $request->type,
    'value' => $request->value,
    'expiry_date' => $request->expiry_date ?? null,
    'usage_limit' => $request->usage_limit ?? null,
    'is_active' => $request->has('is_active') ? 1 : 0,
]);

        return redirect()->route('coupons.index')->with('success', 'Kupon başarıyla oluşturuldu.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Coupon::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Kupon silindi.');
    }
}
