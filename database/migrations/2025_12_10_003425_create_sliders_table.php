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
        Schema::create('sliders', function (Blueprint $table) {
        $table->id();
        $table->string('title')->nullable();      // Örn: Stylish fabric
        $table->string('subtitle')->nullable();   // Örn: Your favorite tee
        $table->string('image');                  // Resim yolu
        $table->string('link')->default('#');     // Butonun gideceği yer
        $table->integer('order')->default(0);     // Sıralama
        $table->boolean('status')->default(1);    // Aktif/Pasif
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};
