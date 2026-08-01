<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('company_profiles', function (Blueprint $t) { $t->id(); $t->string('about_title')->nullable(); $t->text('about_subtitle')->nullable(); $t->string('history_title')->nullable(); $t->text('history')->nullable(); $t->text('vision')->nullable(); $t->json('missions')->nullable(); $t->text('management')->nullable(); $t->text('organization')->nullable(); $t->timestamps(); }); } public function down(): void { Schema::dropIfExists('company_profiles'); } };
