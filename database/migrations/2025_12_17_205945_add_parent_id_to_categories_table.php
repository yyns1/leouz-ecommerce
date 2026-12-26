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
       Schema::table('categories', function (Blueprint $table) {
        // parent_id: Üst kategori ID'si (Boşsa kendisi Ana Kategoridir)
        $table->unsignedBigInteger('parent_id')->nullable()->default(null)->after('id');
        
        // Ana kategori silinirse altları da silinsin (Cascade)
        $table->foreign('parent_id')->references('id')->on('categories')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
      Schema::table('categories', function (Blueprint $table) {
        $table->dropForeign(['parent_id']);
        $table->dropColumn('parent_id');
    });
    }
};
