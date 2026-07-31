<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_offerings', function (Blueprint $table) {
            $table->string('penerbit')->nullable()->after('pdf_path');
            $table->string('masa_berlaku')->nullable()->after('penerbit');
        });
    }

    public function down(): void
    {
        Schema::table('service_offerings', function (Blueprint $table) {
            $table->dropColumn(['penerbit', 'masa_berlaku']);
        });
    }
};
