<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('news_articles')) {
            return;
        }

        Schema::table('news_articles', function (Blueprint $table) {
            if (! Schema::hasColumn('news_articles', 'author')) {
                $table->string('author')->default('Admin Mitra Reka')->after('category');
            }

            if (! Schema::hasColumn('news_articles', 'status')) {
                $table->string('status')->default('published')->index()->after('author');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('news_articles')) {
            return;
        }

        Schema::table('news_articles', function (Blueprint $table) {
            if (Schema::hasColumn('news_articles', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('news_articles', 'author')) {
                $table->dropColumn('author');
            }
        });
    }
};
