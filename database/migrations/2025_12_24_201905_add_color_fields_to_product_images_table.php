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
         Schema::table('product_images', function (Blueprint $table) {
        $table->string('color')->nullable()->after('image_path');
        $table->boolean('is_main')->default(0)->after('color');
        $table->boolean('is_hover')->default(0)->after('is_main');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
        $table->dropColumn(['color', 'is_main', 'is_hover']);
    });
    }
};
