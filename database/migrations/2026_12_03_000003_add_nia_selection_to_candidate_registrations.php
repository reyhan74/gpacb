<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidate_registrations', function (Blueprint $table): void {
            $table->foreignId('nia_selected_by')->nullable()->after('nia_eligible_at')->constrained('users')->nullOnDelete();
            $table->timestamp('nia_selected_at')->nullable()->after('nia_selected_by');
            $table->index(['status', 'nia_selected_at']);
        });
    }

    public function down(): void
    {
        Schema::table('candidate_registrations', function (Blueprint $table): void {
            $table->dropIndex(['status', 'nia_selected_at']);
            $table->dropForeign(['nia_selected_by']);
            $table->dropColumn(['nia_selected_by', 'nia_selected_at']);
        });
    }
};
