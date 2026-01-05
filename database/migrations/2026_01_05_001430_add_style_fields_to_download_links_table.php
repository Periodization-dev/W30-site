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
            $table->string('lead_in_text')->nullable()->after('platform_name');
            $table->string('button_bg_color')->nullable()->default('#ffffff')->after('url');
            $table->string('button_text_color')->nullable()->default('#000000')->after('button_bg_color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('download_links', function (Blueprint $table) {
            $table->dropColumn(['lead_in_text', 'button_bg_color', 'button_text_color']);
        });
    }
};
