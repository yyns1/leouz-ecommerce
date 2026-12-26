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
       Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('header_logo')->nullable(); // Ana Logo
        $table->string('footer_logo')->nullable(); // Footer Logosu (Genelde beyaz olur)
        $table->string('favicon')->nullable();     // Sekme İkonu
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
