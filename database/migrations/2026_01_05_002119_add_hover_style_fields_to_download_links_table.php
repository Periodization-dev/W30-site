<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('download_links', function (Blueprint $table) {
            $table->string('button_hover_bg_color')->nullable()->default('#ffffff')->after('button_bg_color');
            $table->string('button_hover_text_color')->nullable()->default('#000000')->after('button_text_color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('download_links', function (Blueprint $table) {
            $table->dropColumn(['button_hover_bg_color', 'button_hover_text_color']);
        });
    }
};
