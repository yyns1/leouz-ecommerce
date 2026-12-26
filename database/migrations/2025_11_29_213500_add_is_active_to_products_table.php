<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // KONTROL ET: Sütun zaten varsa ekleme, yoksa ekle.
        // Bu sayede "Column already exists" hatası almazsın.
        if (!Schema::hasColumn('products', 'is_active')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('is_active')->default(1)->after('created_at');
            });
        }
    }

    public function down(): void
    {
        // KONTROL ET: Sütun varsa sil, yoksa elleme.
        // Bu sayede "Can't drop column" hatası almazsın.
        if (Schema::hasColumn('products', 'is_active')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }
};