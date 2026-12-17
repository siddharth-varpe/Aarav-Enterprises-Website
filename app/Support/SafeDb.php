<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Database\SQLiteDatabaseDoesNotExistException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PDOException;

class SafeDb
{
    public static function likeOperator(): string
    {
        return DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
    }
    /**
     * Execute a database query on public-facing routes and return a safe default
     * when the database connection or schema is unavailable.
     *
     * @template T
     *
     * @param  callable(): T  $callback
     * @param  T  $default
     * @return T
     */
    public static function run(callable $callback, mixed $default = null): mixed
    {
        try {
            return $callback();
        } catch (QueryException|PDOException|SQLiteDatabaseDoesNotExistException $exception) {
            Log::warning('Public database fallback triggered.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return $default;
        }
    }
}
