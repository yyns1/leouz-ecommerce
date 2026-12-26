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
       Schema::create('brands', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Marka Adı (Nike, Adidas vs.)
        $table->string('slug')->unique(); // Link için (nike, adidas)
        $table->boolean('status')->default(1); // Aktif/Pasif
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
