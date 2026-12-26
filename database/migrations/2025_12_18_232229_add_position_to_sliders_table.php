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
        // 'main' = Ana Slider, 'bottom' = Alt Slider (Varsayılan 'main' olsun ki eskiler bozulmasın)
        $table->string('position')->default('main')->after('id'); 
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('sliders', function (Blueprint $table) {
        $table->dropColumn('position');
    });
    }
};
