<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('twibbon_campaigns', function(Blueprint $t){$t->id();$t->string('title');$t->string('slug')->unique();$t->text('description')->nullable();$t->string('creator_name');$t->string('creator_avatar_path')->nullable();$t->string('visibility')->default('public')->index();$t->string('access_code_hash')->nullable();$t->unsignedInteger('supporter_count')->default(0);$t->unsignedInteger('visit_count')->default(0);$t->unsignedInteger('upload_count')->default(0);$t->unsignedInteger('download_count')->default(0);$t->boolean('show_platform_watermark')->default(false);$t->boolean('is_active')->default(true);$t->timestamps();}); }
 public function down(): void { Schema::dropIfExists('twibbon_campaigns'); }
};
