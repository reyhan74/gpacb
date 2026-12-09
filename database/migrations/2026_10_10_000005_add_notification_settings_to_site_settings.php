<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->boolean('email_notifications_enabled')->default(false);
            $table->string('mail_host')->nullable();
            $table->unsignedSmallInteger('mail_port')->nullable();
            $table->string('mail_scheme', 10)->nullable();
            $table->string('mail_username')->nullable();
            $table->text('mail_password')->nullable();
            $table->string('mail_from_address')->nullable();
            $table->string('mail_from_name')->nullable();
            $table->boolean('whatsapp_notifications_enabled')->default(false);
            $table->string('whatsapp_api_url')->nullable();
            $table->text('whatsapp_api_token')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'email_notifications_enabled', 'mail_host', 'mail_port', 'mail_scheme',
                'mail_username', 'mail_password', 'mail_from_address', 'mail_from_name',
                'whatsapp_notifications_enabled', 'whatsapp_api_url', 'whatsapp_api_token',
            ]);
        });
    }
};
