<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // <-- BU ÇOK ÖNEMLİ
use Illuminate\Support\Str;        // <-- BU ÇOK ÖNEMLİ

return new class extends Migration
{
    public function up(): void
    {
        // 1. Kolonu önce NULLABLE (Boş olabilir) olarak ekle
        if (!Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('name');
            });
        }

        // 2. Verileri doldur (DB::table kullanarak SİLİNMİŞLER DAHİL hepsini alıyoruz)
        $products = DB::table('products')->get();

        foreach ($products as $product) {
            // İsim boşsa 'urun-ID' yap, doluysa 'isim-ID' yap
            $sourceName = !empty($product->name) ? $product->name : 'urun';
            $slug = Str::slug($sourceName) . '-' . $product->id;

            DB::table('products')
                ->where('id', $product->id)
                ->update(['slug' => $slug]);
        }

        // 3. Artık herkesin slug'ı var, kolonu ZORUNLU (Not Null) yap
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }
    }
};
