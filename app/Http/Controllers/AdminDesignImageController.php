<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDesignImageController extends Controller
{
    /**
     * Download a customer-uploaded design image.
     *
     * The `path` query-parameter is validated to ensure it:
     *  - Resolves only within the `storage/app/public` disk.
     *  - Actually exists on disk.
     *
     * Route is protected by the `auth` middleware so only
     * logged-in admin users can access it.
     */
    public function download(Request $request): StreamedResponse|\Illuminate\Http\RedirectResponse
    {
        $relativePath = $request->query('path', '');

        // Sanitize: reject empty paths or any path traversal attempts
        if (
            $relativePath === '' ||
            str_contains($relativePath, '..') ||
            str_starts_with($relativePath, '/')
        ) {
            abort(400, 'Invalid file path.');
        }

        // Confirm the file exists on the public disk
        if (! Storage::disk('public')->exists($relativePath)) {
            abort(404, 'Design image not found.');
        }

        $fileName  = basename($relativePath);
        $mimeType  = Storage::disk('public')->mimeType($relativePath) ?: 'application/octet-stream';

        return Storage::disk('public')->download($relativePath, $fileName, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
}
