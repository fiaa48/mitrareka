<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('admin_notifications', function (Blueprint $table) { $table->id(); $table->foreignId('admin_profile_id')->nullable()->constrained('admin_profiles')->nullOnDelete(); $table->string('type', 40); $table->string('title'); $table->text('body'); $table->string('url')->nullable(); $table->json('data')->nullable(); $table->timestamp('read_at')->nullable(); $table->timestamps(); }); Schema::table('admin_profiles', fn (Blueprint $table) => $table->boolean('notification_sound_enabled')->default(true)); } public function down(): void { Schema::table('admin_profiles', fn (Blueprint $table) => $table->dropColumn('notification_sound_enabled')); Schema::dropIfExists('admin_notifications'); } };
