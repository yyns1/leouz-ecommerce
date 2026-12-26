<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    // 1. Üye Listesi
    public function index()
    {
        // Kendisi hariç tüm üyeleri getir (Kendini yanlışlıkla banlamasın diye)
        $users = User::where('id', '!=', Auth::id())->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    // 2. Yasakla / Aç (Toggle)
    public function toggleBan($id)
    {
        $user = User::findOrFail($id);

        // Durumu tersine çevir (1 ise 0, 0 ise 1 yap)
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'Yasak kaldırıldı.' : 'Üye yasaklandı.';
        
        return redirect()->back()->with('success', $status);
    }
    
    // 3. Üyeyi Sil (Opsiyonel - Veritabanından tamamen siler)
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->back()->with('success', 'Üye kaydı silindi.');
    }
}