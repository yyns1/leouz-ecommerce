<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Kupon Kodu (DEMO20)
            $table->string('type'); // 'percent' veya 'fixed'
            $table->decimal('value', 10, 2); // İndirim Miktarı (10.00)
            
            // Limit Alanları (Hata veren yerleri buraya ekliyoruz)
            $table->integer('usage_limit')->nullable(); // Toplam Limit
            $table->integer('used_count')->default(0);  // Kullanılan Sayısı
            
            $table->date('expiry_date')->nullable(); // Son Tarih
            $table->boolean('is_active')->default(1); // Aktif/Pasif
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};