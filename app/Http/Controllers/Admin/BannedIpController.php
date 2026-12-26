<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BannedIp;

class BannedIpController extends Controller
{
    // 1. Yasaklı Listesini Göster
    public function index()
    {
        $bannedIps = BannedIp::latest()->paginate(20);
        return view('admin.banned.index', compact('bannedIps'));
    }

    // 2. Yeni IP Banla (Log Sayfasından gelen istek)
    public function store(Request $request)
    {
        $request->validate(['ip_address' => 'required|ip']);

        // Zaten banlı mı kontrol et
        if (BannedIp::where('ip_address', $request->ip_address)->exists()) {
            return back()->with('error', 'Bu IP adresi zaten yasaklı listesinde.');
        }

        // Yasakla
        BannedIp::create([
            'ip_address' => $request->ip_address,
            'reason' => 'Admin Panelinden Manuel Banlandı',
        ]);

        // İşlemi Logla (Admin banladı diye görünsün)
        activity()
            ->causedBy(auth()->user())
            ->withProperties(['banlanan_ip' => $request->ip_address])
            ->log('ip_manuel_banlandi');

        return back()->with('success', 'IP adresi başarıyla engellendi.');
    }

    // 3. Banı Kaldır (Sil)
    public function destroy($id)
    {
        $banned = BannedIp::findOrFail($id);
        $ip = $banned->ip_address;
        
        $banned->delete();

        // Logla
        activity()
            ->causedBy(auth()->user())
            ->withProperties(['acilan_ip' => $ip])
            ->log('ip_bani_kaldirildi');

        return back()->with('success', 'IP yasağı kaldırıldı.');
    }
}