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
       Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siparişi veren
        $table->string('order_no')->unique(); // Örn: SIP-2023001
        $table->decimal('total_price', 10, 2); // Toplam Tutar
        
        // Gelecek planın için Kupon Alanı (Boş olabilir)
        $table->string('coupon_code')->nullable(); 
        $table->decimal('discount_amount', 10, 2)->default(0); // İndirim tutarı

        $table->string('payment_method'); // 'havale' veya 'kredi_karti'
        $table->string('status')->default('bekliyor'); // bekliyor, odendi, kargolandi
        
        // Basit adres alanları (İstersen detaylandırabilirsin)
        $table->string('name'); // Alıcı Adı
        $table->string('phone');
        $table->text('address');
        $table->string('city');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
