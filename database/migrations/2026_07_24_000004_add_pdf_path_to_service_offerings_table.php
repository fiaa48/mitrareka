<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('service_offerings')) {
            return;
        }

        // Cek apakah kolom sudah ada, jika sudah ada, skip
        if (Schema::hasColumn('service_offerings', 'pdf_path') && Schema::hasColumn('service_offerings', 'pdf_original_name')) {
            return;
        }

        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->addColumnsForSqlite();
            return;
        }

        // Untuk database lain (MySQL, PostgreSQL, dll.)
        Schema::table('service_offerings', function (Blueprint $table) {
            if (! Schema::hasColumn('service_offerings', 'pdf_path')) {
                $table->text('pdf_path')->nullable();
            }
            if (! Schema::hasColumn('service_offerings', 'pdf_original_name')) {
                $table->string('pdf_original_name')->nullable()->after('pdf_path');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('service_offerings')) {
            return;
        }

        if (DB::connection()->getDriverName() === 'sqlite') {
            // Untuk SQLite, kita tidak bisa menghapus kolom dengan mudah, jadi skip
            // Atau kita bisa melakukan pendekatan serupa dengan membuat tabel baru tanpa kolom tersebut
            $this->dropColumnsForSqlite();
            return;
        }

        Schema::table('service_offerings', function (Blueprint $table) {
            if (Schema::hasColumn('service_offerings', 'pdf_path')) {
                $table->dropColumn('pdf_path');
            }
            if (Schema::hasColumn('service_offerings', 'pdf_original_name')) {
                $table->dropColumn('pdf_original_name');
            }
        });
    }

    private function addColumnsForSqlite(): void
    {
        // Ambil daftar kolom yang ada saat ini
        $columns = DB::select('PRAGMA table_info(service_offerings)');
        $columnNames = array_column($columns, 'name');

        // Jika kedua kolom sudah ada, skip
        if (in_array('pdf_path', $columnNames) && in_array('pdf_original_name', $columnNames)) {
            return;
        }

        DB::statement('PRAGMA foreign_keys = OFF');

        // Buat daftar kolom untuk tabel baru, tambahkan pdf_path dan pdf_original_name
        $newColumns = $columnNames;
        if (!in_array('pdf_path', $columnNames)) {
            $newColumns[] = 'pdf_path';
        }
        if (!in_array('pdf_original_name', $columnNames)) {
            $newColumns[] = 'pdf_original_name';
        }

        // Buat definisi kolom untuk CREATE TABLE
        $columnDefs = [];
        foreach ($columns as $col) {
            $type = strtoupper($col->type);
            $nullable = $col->notnull ? 'NOT NULL' : 'DEFAULT NULL';
            $primary = $col->pk ? 'PRIMARY KEY' : '';
            $default = $col->dflt_value !== null ? "DEFAULT {$col->dflt_value}" : '';
            $columnDefs[] = trim("{$col->name} {$type} {$nullable} {$primary} {$default}");
        }

        // Tambahkan kolom baru
        if (!in_array('pdf_path', $columnNames)) {
            $columnDefs[] = 'pdf_path TEXT DEFAULT NULL';
        }
        if (!in_array('pdf_original_name', $columnNames)) {
            $columnDefs[] = 'pdf_original_name VARCHAR DEFAULT NULL';
        }

        $columnDefsSql = implode(', ', $columnDefs);

        DB::statement("CREATE TABLE service_offerings_new ({$columnDefsSql})");

        // Salin data dari tabel lama ke tabel baru
        $selectColumns = implode(', ', $columnNames);
        DB::statement("INSERT INTO service_offerings_new ({$selectColumns}) SELECT {$selectColumns} FROM service_offerings");

        DB::statement('DROP TABLE service_offerings');
        DB::statement('ALTER TABLE service_offerings_new RENAME TO service_offerings');
        DB::statement('PRAGMA foreign_keys = ON');
    }

    private function dropColumnsForSqlite(): void
    {
        // Untuk SQLite, drop column tidak didukung langsung, jadi kita buat tabel baru tanpa kolom tersebut
        $columns = DB::select('PRAGMA table_info(service_offerings)');
        $columnNames = array_column($columns, 'name');

        // Hapus pdf_path dan pdf_original_name dari daftar kolom
        $keepColumns = array_filter($columnNames, function ($name) {
            return !in_array($name, ['pdf_path', 'pdf_original_name']);
        });

        // Jika tidak ada perubahan, skip
        if (count($keepColumns) === count($columnNames)) {
            return;
        }

        DB::statement('PRAGMA foreign_keys = OFF');

        // Buat definisi kolom untuk tabel baru
        $columnDefs = [];
        foreach ($columns as $col) {
            if (in_array($col->name, ['pdf_path', 'pdf_original_name'])) {
                continue;
            }
            $type = strtoupper($col->type);
            $nullable = $col->notnull ? 'NOT NULL' : 'DEFAULT NULL';
            $primary = $col->pk ? 'PRIMARY KEY' : '';
            $default = $col->dflt_value !== null ? "DEFAULT {$col->dflt_value}" : '';
            $columnDefs[] = trim("{$col->name} {$type} {$nullable} {$primary} {$default}");
        }

        $columnDefsSql = implode(', ', $columnDefs);

        DB::statement("CREATE TABLE service_offerings_new ({$columnDefsSql})");

        // Salin data
        $selectColumns = implode(', ', $keepColumns);
        DB::statement("INSERT INTO service_offerings_new ({$selectColumns}) SELECT {$selectColumns} FROM service_offerings");

        DB::statement('DROP TABLE service_offerings');
        DB::statement('ALTER TABLE service_offerings_new RENAME TO service_offerings');
        DB::statement('PRAGMA foreign_keys = ON');
    }
};
