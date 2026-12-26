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
        Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Ürün Adı
        $table->text('description')->nullable(); // Açıklama (Boş geçilebilir)
        $table->decimal('price', 10, 2); // Fiyat (1500.50 gibi kuruşlu para birimi)
        $table->string('image')->nullable(); // Resim yolu
        
        // İlişki (Bu ürün hangi kategoriye ait?)
        // C#'taki Foreign Key mantığı:
        $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
        
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
