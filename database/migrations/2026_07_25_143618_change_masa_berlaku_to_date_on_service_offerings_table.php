<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_offerings', function (Blueprint $table) {
            $table->date('masa_berlaku')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('service_offerings', function (Blueprint $table) {
            $table->string('masa_berlaku')->nullable()->change();
        });
    }
};
