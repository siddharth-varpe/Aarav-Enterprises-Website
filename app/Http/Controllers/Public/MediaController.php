<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Support\SafeDb;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function show(string $path): Response
    {
        $cleanPath = ltrim(str_replace("\0", '', $path), '/');

        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            abort(404);
        }

        $asset = SafeDb::run(fn () => MediaAsset::query()->where('path', $cleanPath)->first());

        if ($asset) {
            $binary = base64_decode($asset->contents, true);
            if ($binary !== false) {
                return response($binary, 200, [
                    'Content-Type' => $asset->mime_type,
                    'Cache-Control' => 'public, max-age=31536000, immutable',
                ]);
            }
        }

        $disk = Storage::disk('public');
        if ($disk->exists($cleanPath)) {
            $mime = $disk->mimeType($cleanPath) ?: 'application/octet-stream';

            return response($disk->get($cleanPath), 200, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }

        abort(404);
    }
}
