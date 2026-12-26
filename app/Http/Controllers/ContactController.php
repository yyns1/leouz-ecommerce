<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{  
    // 1. Doğrulama
    $request->validate([
        'name' => 'required|min:3|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:20',
        'subject' => 'required|min:3|max:255',
        'message' => 'required|min:5|max:5000',
    ]);

    // 2. Güvenli Kaydetme - HTML Tag'lerini Temizle
    \App\Models\Contact::create([
        'name' => strip_tags(trim($request->name)),           // ✅ HTML temizlendi
        'email' => filter_var(trim($request->email), FILTER_SANITIZE_EMAIL), // ✅ Email temizlendi
        'phone' => strip_tags(trim($request->phone ?? '')),    // ✅ HTML temizlendi
        'subject' => strip_tags(trim($request->subject)),      // ✅ HTML temizlendi
        'message' => strip_tags(trim($request->message)),     // ✅ HTML temizlendi
        'ip_address' => $request->ip()                        // ✅ IP zaten güvenli
    ]);

    // 3. Geri Bildirim
    return back()->with('success', 'Your message has been received! We will get back to you as soon as possible.');
}
    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        //
    }
}
