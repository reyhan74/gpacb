<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('site_settings', 'kta_background_path')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->string('kta_background_path')->nullable();
                $table->string('kta_layout_mode', 20)->default('standard'); // standard atau canva_bg
            });
        }
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['kta_background_path', 'kta_layout_mode']);
        });
    }
};
