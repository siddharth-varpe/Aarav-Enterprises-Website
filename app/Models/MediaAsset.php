<?php

namespace App\Models;

use App\Support\SafeDb;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class MediaAsset extends Model
{
    protected $fillable = [
        'path',
        'mime_type',
        'contents',
    ];

    public static function storeBytes(string $path, string $mimeType, string $rawBytes): void
    {
        SafeDb::run(function () use ($path, $mimeType, $rawBytes): void {
            if (! Schema::hasTable('media_assets')) {
                return;
            }

            self::query()->updateOrCreate(
                ['path' => ltrim($path, '/')],
                [
                    'mime_type' => $mimeType,
                    'contents' => base64_encode($rawBytes),
                ]
            );
        });
    }

    public static function removePath(?string $path): void
    {
        if (! $path) {
            return;
        }

        SafeDb::run(function () use ($path): void {
            if (! Schema::hasTable('media_assets')) {
                return;
            }

            self::query()->where('path', ltrim($path, '/'))->delete();
        });
    }
}
