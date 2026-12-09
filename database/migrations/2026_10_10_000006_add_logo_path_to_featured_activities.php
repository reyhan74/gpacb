<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('featured_activities', 'logo_path')) {
            Schema::table('featured_activities', function (Blueprint $table): void {
                $table->string('logo_path')->nullable()->after('icon');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('featured_activities', 'logo_path')) {
            Schema::table('featured_activities', function (Blueprint $table): void {
                $table->dropColumn('logo_path');
            });
        }
    }
};
