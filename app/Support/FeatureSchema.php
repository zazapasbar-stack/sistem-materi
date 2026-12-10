<?php

namespace App\Support;

use Illuminate\Support\Facades\Schema;

class FeatureSchema
{
    private static array $cache = [];

    /**
     * Safely check whether an optional feature table has been migrated.
     */
    public static function hasTable(string $table): bool
    {
        if (array_key_exists($table, self::$cache)) {
            return self::$cache[$table];
        }

        try {
            return self::$cache[$table] = Schema::hasTable($table);
        } catch (\Throwable $e) {
            return self::$cache[$table] = false;
        }
    }

    /**
     * Check if all new LMS extension tables exist.
     */
    public static function allExtendedReady(): bool
    {
        foreach (['pengumumans', 'materi_diskusis', 'materi_progress', 'materi_logs', 'kuis_soals', 'kuis_hasils'] as $table) {
            if (! self::hasTable($table)) {
                return false;
            }
        }

        return true;
    }
}
