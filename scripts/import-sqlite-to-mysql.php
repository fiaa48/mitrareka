<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$sqlitePath = $root . DIRECTORY_SEPARATOR . 'mitrareka.backup-before-mysql-migration';

if (! is_file($sqlitePath)) {
    fwrite(STDERR, "SQLite backup not found: {$sqlitePath}\n");
    exit(1);
}

$sqlite = new PDO('sqlite:' . $sqlitePath);
$sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sqlite->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$mysql = new PDO('mysql:host=127.0.0.1;port=3306;dbname=mitrareka;charset=utf8mb4', 'root', '');
$mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$mysql->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$tables = $sqlite
    ->query("select name from sqlite_master where type = 'table' and name not like 'sqlite_%' order by name")
    ->fetchAll(PDO::FETCH_COLUMN);

try {
    $mysql->exec('SET FOREIGN_KEY_CHECKS=0');

    foreach ($tables as $table) {
        $quotedTable = quoteIdentifier($table);
        $exists = $mysql->prepare(
            'select count(*) from information_schema.tables where table_schema = database() and table_name = ?'
        );
        $exists->execute([$table]);

        if ((int) $exists->fetchColumn() === 0) {
            throw new RuntimeException("MySQL table does not exist: {$table}");
        }

        $mysql->exec("TRUNCATE TABLE {$quotedTable}");

        $columns = $sqlite
            ->query("PRAGMA table_info(" . quoteSqliteIdentifier($table) . ')')
            ->fetchAll(PDO::FETCH_COLUMN, 1);

        $rows = $sqlite->query('SELECT * FROM ' . quoteSqliteIdentifier($table))->fetchAll();

        if ($rows !== []) {
            $columnSql = implode(', ', array_map('quoteIdentifier', $columns));
            $placeholders = implode(', ', array_fill(0, count($columns), '?'));
            $insert = $mysql->prepare("INSERT INTO {$quotedTable} ({$columnSql}) VALUES ({$placeholders})");

            foreach ($rows as $row) {
                $insert->execute(array_map(static fn (string $column) => $row[$column], $columns));
            }
        }

        $sourceCount = count($rows);
        $targetCount = (int) $mysql->query("SELECT COUNT(*) FROM {$quotedTable}")->fetchColumn();

        if ($sourceCount !== $targetCount) {
            throw new RuntimeException("Row count mismatch for {$table}: sqlite={$sourceCount}, mysql={$targetCount}");
        }

        echo "{$table}: {$targetCount}\n";
    }

    $mysql->exec('SET FOREIGN_KEY_CHECKS=1');
} catch (Throwable $e) {
    try {
        $mysql->exec('SET FOREIGN_KEY_CHECKS=1');
    } catch (Throwable) {
    }

    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}

function quoteIdentifier(string $identifier): string
{
    return '`' . str_replace('`', '``', $identifier) . '`';
}

function quoteSqliteIdentifier(string $identifier): string
{
    return '"' . str_replace('"', '""', $identifier) . '"';
}
