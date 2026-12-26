<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        // Sorguyu başlat (İlişkilerle beraber)
        $query = Activity::with('causer', 'subject')->latest();

        // 1. ARAMA YAPILDIYSA (Kullanıcı Adına Göre)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('causer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 2. İŞLEM TÜRÜNE GÖRE FİLTRE (DÜZELTİLEN KISIM)
        if ($request->filled('type')) {
            $type = $request->type;
            
            // Hem 'description' hem de 'event' sütununda ara!
            // Böylece hem 'created' (event) hem de 'giris_yapti' (description) yakalanır.
            $query->where(function($q) use ($type) {
                $q->where('description', $type)
                  ->orWhere('event', $type);
            });
        }

        // Sonuçları getir
        $activities = $query->paginate(20)->withQueryString();
        
        return view('admin.activity.index', compact('activities'));
    }
}