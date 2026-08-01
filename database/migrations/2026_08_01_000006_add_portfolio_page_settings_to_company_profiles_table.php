<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::table('company_profiles', function (Blueprint $table) { $table->string('portfolio_hero_eyebrow',80)->nullable(); $table->string('portfolio_hero_title')->nullable(); $table->text('portfolio_hero_subtitle')->nullable(); $table->string('portfolio_hero_image_path')->nullable(); }); } public function down(): void { Schema::table('company_profiles', fn (Blueprint $table) => $table->dropColumn(['portfolio_hero_eyebrow','portfolio_hero_title','portfolio_hero_subtitle','portfolio_hero_image_path'])); } };
