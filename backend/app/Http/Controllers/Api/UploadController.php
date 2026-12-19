<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:8192', 'mimes:png,jpg,jpeg,webp,mp3'],
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $filename = time().'-'.Str::lower(Str::random(10)).'.'.$ext;

        // Save directly into shared frontend/public/uploads so Nuxt serves /uploads/<file> cleanly
        $frontendUploads = realpath(base_path('../frontend/public'))
            ? base_path('../frontend/public/uploads')
            : public_path('uploads');

        if (! is_dir($frontendUploads)) {
            mkdir($frontendUploads, 0755, true);
        }

        $size = $file->getSize();
        $mime = $file->getMimeType();
        $file->move($frontendUploads, $filename);

        return response()->json([
            'url' => '/uploads/'.$filename,
            'size' => $size,
            'type' => $mime,
        ]);
    }
}
