<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator; 
use App\Models\Category;
use App\Models\SocialMedia;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive(); 

        // 1. GENEL AYARLAR (LOGO VB.) - DÜZELTİLDİ ✅
        // Hatanın sebebi burasıydı. Try-Catch ve Schema kontrolü ekledik.
        $settings = null;
        try {
            if (Schema::hasTable('settings')) {
                $settings = Setting::first(); 
            }
        } catch (\Exception $e) {
            // Tablo yoksa veya hata varsa $settings null kalır, sistem çökmez.
        }
        View::share('settings', $settings); 


        // 2. SOSYAL MEDYA
        $socials = collect([]); 
        try {
            if (Schema::hasTable('social_media')) {
                $socials = SocialMedia::where('status', 1)->get();
            }
        } catch (\Exception $e) {
            // Hata yok sayılır
        }
        View::share('socials', $socials);


        // 3. MEGA MENU KATEGORİLERİ
        $menuCategories = collect([]); 
        try {
            if (Schema::hasTable('categories')) {
                $menuCategories = Category::where('show_in_menu', 1)
                        ->where('is_active', 1) // <--- YENİ EKLENEN
                                        ->with(['products' => function($query) {
                                            $query->latest()->take(5);
                                        }])
                                        ->take(4)
                                        ->get();
            }
        } catch (\Exception $e) {
            // Hata yok sayılır
        }
        View::share('menuCategories', $menuCategories);
       $globalCategories = collect([]);
        try {
            // Tablo var mı kontrolü
            if (Schema::hasTable('categories')) {
                
                $globalCategories = \App\Models\Category::query()
    ->where('is_active', 1) // 1. Sadece AKTİF ana kategorileri getir
    ->where(function($q) {
        // (Parent ID null OLSUN VEYA 0 OLSUN) parantez içine aldık
        $q->whereNull('parent_id')->orWhere('parent_id', 0);
    })
    ->with(['children' => function($query) {
        // 2. Alt kategorileri çekerken de SADECE AKTİF olanları getir
        $query->where('is_active', 1);
    }])
    ->get();
            }
        } catch (\Exception $e) {
            // Hata olursa boş dizi döner, sistem çökmez
        }
        
        // Tüm View'larla paylaş
        View::share('sidebarCategories', $globalCategories);
}}
