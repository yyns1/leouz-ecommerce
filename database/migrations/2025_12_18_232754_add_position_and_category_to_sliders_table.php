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
        Schema::table('sliders', function (Blueprint $table) {
            // position zaten var olduğu için o satırı sildik!
            
            // Sadece category_id ekliyoruz
            // (after('position') diyebiliriz çünkü position sütununun var olduğunu biliyoruz)
            $table->unsignedBigInteger('category_id')->nullable()->after('position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sliders', function (Blueprint $table) {
            $table->dropColumn('category_id');
        });
    }
};