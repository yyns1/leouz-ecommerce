<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      // 1. Ürünlere "Neler Var?" bilgisini ekliyoruz
    Schema::table('products', function (Blueprint $table) {
        $table->string('sizes')->nullable(); // Örn: "S,M,L,XL"
        $table->string('colors')->nullable(); // Örn: "Kırmızı,Mavi,Siyah"
    });

    // 2. Sipariş Detayına "Müşteri Ne Seçti?" bilgisini ekliyoruz
    Schema::table('order_items', function (Blueprint $table) {
        $table->string('size')->nullable(); // Örn: "M"
        $table->string('color')->nullable(); // Örn: "Kırmızı"
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products_and_items', function (Blueprint $table) {
            //
        });
    }
};
