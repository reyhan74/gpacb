<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidate_registrations', function (Blueprint $table): void {
            $table->timestamp('nia_data_completed_at')->nullable()->after('nia_eligible_at');
            $table->foreignId('nia_approved_by')->nullable()->after('approved_by')->constrained('users')->nullOnDelete();
            $table->timestamp('nia_approved_at')->nullable()->after('nia_approved_by');
        });
    }

    public function down(): void
    {
        Schema::table('candidate_registrations', function (Blueprint $table): void {
            $table->dropForeign(['nia_approved_by']);
            $table->dropColumn(['nia_data_completed_at', 'nia_approved_by', 'nia_approved_at']);
        });
    }
};
