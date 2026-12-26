<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // <-- İŞTE EKSİK OLAN BU SATIR!

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Puanı boş geçilebilir yap
            DB::statement("ALTER TABLE reviews MODIFY rating INTEGER NULL;");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Geri alırken tekrar zorunlu yapabiliriz (Opsiyonel)
        Schema::table('reviews', function (Blueprint $table) {
            // DB::statement("ALTER TABLE reviews MODIFY rating INTEGER NOT NULL;");
        });
    }
};