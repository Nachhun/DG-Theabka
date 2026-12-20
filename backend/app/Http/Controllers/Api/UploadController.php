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
            'file' => ['required', 'file', 'max:15360', 'mimes:png,jpg,jpeg,webp,gif,heic,heif,mp3'],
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

    public function storeTemplateZip(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:25600', 'mimes:zip'],
            'slug' => ['nullable', 'string', 'max:60'],
        ]);

        if (! class_exists(\ZipArchive::class)) {
            return response()->json(['statusMessage' => 'PHP ZipArchive extension is not enabled on this server.'], 500);
        }

        $file = $request->file('file');
        $rawSlug = $request->input('slug') ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slug = Str::slug($rawSlug) ?: ('suite-'.time());
        $slug = $slug.'-'.Str::lower(Str::random(4));

        $templatesRoot = realpath(base_path('../frontend/public'))
            ? base_path('../frontend/public/templates')
            : public_path('templates');
        $targetDir = $templatesRoot.DIRECTORY_SEPARATOR.$slug;

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $allowedExt = ['html', 'htm', 'css', 'js', 'png', 'jpg', 'jpeg', 'webp', 'gif', 'woff', 'woff2', 'ttf', 'mp3', 'json'];
        $maxEntryBytes = 20 * 1024 * 1024;
        $maxTotalBytes = 100 * 1024 * 1024;
        $totalBytes = 0;
        $zip = new \ZipArchive;
        if ($zip->open($file->getRealPath()) !== true) {
            return response()->json(['statusMessage' => 'Could not open ZIP archive.'], 422);
        }

        $indexRelPath = null;
        $thumbRelPath = null;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entryName = str_replace('\\', '/', $zip->getNameIndex($i));
            if (str_ends_with($entryName, '/') || str_contains($entryName, '__MACOSX')) {
                continue;
            }
            // Prevent Zip Slip path traversal
            if (str_starts_with($entryName, '/') || str_contains($entryName, '..')) {
                continue;
            }
            // Reject symlink entries
            $opsys = 0;
            $attr = 0;
            if ($zip->getExternalAttributesIndex($i, $opsys, $attr)
                && $opsys === \ZipArchive::OPSYS_UNIX
                && (($attr >> 16) & 0170000) === 0120000) {
                continue;
            }
            $ext = strtolower(pathinfo($entryName, PATHINFO_EXTENSION));
            if (! in_array($ext, $allowedExt, true)) {
                continue;
            }

            $stat = $zip->statIndex($i);
            $entrySize = is_array($stat) && isset($stat['size']) ? (int) $stat['size'] : 0;
            if ($entrySize > $maxEntryBytes) {
                $zip->close();

                return response()->json(['statusMessage' => 'A file in the ZIP exceeds the 20 MB per-file limit.'], 422);
            }
            $totalBytes += $entrySize;
            if ($totalBytes > $maxTotalBytes) {
                $zip->close();

                return response()->json(['statusMessage' => 'ZIP archive exceeds the 100 MB total uncompressed limit.'], 422);
            }

            $destPath = $targetDir.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $entryName);
            $destParent = dirname($destPath);
            if (! is_dir($destParent)) {
                mkdir($destParent, 0755, true);
            }

            $stream = $zip->getStream($entryName);
            if ($stream) {
                $content = stream_get_contents($stream);
                fclose($stream);
                if ($content !== false) {
                    if (strtolower(basename($entryName)) === 'index.html') {
                        if (! str_contains($content, '/templates/dg-bridge.js')) {
                            $bridgeTag = "\n  <script src=\"/templates/dg-bridge.js\"></script>\n</body>";
                            $content = str_ireplace('</body>', $bridgeTag, $content);
                        }
                        if ($indexRelPath === null) {
                            $indexRelPath = $entryName;
                        }
                    }
                    if ($thumbRelPath === null && in_array($ext, ['webp', 'jpg', 'jpeg', 'png'], true)) {
                        $thumbRelPath = $entryName;
                    }
                    file_put_contents($destPath, $content);
                }
            }
        }
        $zip->close();

        if (! $indexRelPath) {
            return response()->json(['statusMessage' => 'ZIP archive must contain an index.html file.'], 422);
        }

        return response()->json([
            'customHtmlUrl' => '/templates/'.$slug.'/'.$indexRelPath,
            'thumbnailUrl' => $thumbRelPath ? '/templates/'.$slug.'/'.$thumbRelPath : '',
            'slug' => $slug,
        ]);
    }
}
