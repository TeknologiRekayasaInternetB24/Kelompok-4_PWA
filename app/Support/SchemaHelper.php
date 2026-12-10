<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Helper migrasi untuk constraint yang tidak didukung langsung oleh Schema Builder.
 */
class SchemaHelper
{
    /**
     * Tambah check constraint `kolom IN (...)`. Hanya dijalankan pada PostgreSQL.
     *
     * @param  array<int, string>  $values
     */
    public static function checkIn(string $table, string $column, array $values): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $list = implode(', ', array_map(fn (string $v): string => "'".str_replace("'", "''", $v)."'", $values));

        DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$table}_{$column}_check CHECK ({$column} IN ({$list}))");
    }

    /**
     * Tambah check constraint bebas. Hanya dijalankan pada PostgreSQL.
     */
    public static function check(string $table, string $name, string $expression): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$expression})");
    }

    /**
     * Partial unique index yang mengabaikan baris soft delete.
     *
     * @param  array<int, string>  $columns
     */
    public static function uniqueActive(string $table, array $columns): void
    {
        $name = $table.'_'.implode('_', $columns).'_aktif_unique';
        $cols = implode(', ', $columns);

        DB::statement("CREATE UNIQUE INDEX {$name} ON {$table} ({$cols}) WHERE deleted_at IS NULL");
    }
}
