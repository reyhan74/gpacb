<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('twibbon_supports',function(Blueprint $t){$t->id();$t->foreignId('twibbon_campaign_id')->constrained()->cascadeOnDelete();$t->string('visitor_hash',128);$t->timestamps();$t->unique(['twibbon_campaign_id','visitor_hash']);});}public function down():void{Schema::dropIfExists('twibbon_supports');}};
