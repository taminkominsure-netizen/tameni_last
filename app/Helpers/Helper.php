<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

if (!function_exists('uploadImage')) {
    /**
     * Upload an image to the public path, optionally deleting the old one.
     *
     * Security: validates MIME type, uses UUID filenames, restricts extensions.
     *
     * @param  \Illuminate\Http\UploadedFile  $image
     * @param  string  $path   Relative directory inside public/ (e.g. 'images/services/')
     * @param  string|null  $old_image  Previous filename to delete
     * @return string  The new filename
     *
     * @throws \InvalidArgumentException If file type is not allowed
     */
    function uploadImage($image, string $path, ?string $old_image = null): string
    {
        // Allowed MIME types and their extensions
        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            'image/svg+xml' => 'svg',
        ];

        // Validate MIME type (server-side, not client-supplied extension)
        $mime = $image->getMimeType();
        if (!isset($allowedMimes[$mime])) {
            throw new \InvalidArgumentException(
                'نوع الملف غير مسموح. الأنواع المسموحة: JPG, PNG, GIF, WebP, SVG'
            );
        }

        // Max file size: 5 MB
        if ($image->getSize() > 5 * 1024 * 1024) {
            throw new \InvalidArgumentException('حجم الملف يتجاوز الحد المسموح (5 MB)');
        }

        // Sanitise path — prevent directory traversal
        $path = str_replace(['..', "\0"], '', $path);

        if ($old_image) {
            deleteImage($old_image, $path);
        }

        $fullPath = public_path($path);

        if (!File::exists($fullPath)) {
            File::makeDirectory($fullPath, 0755, true);
        }

        // Use UUID filename to prevent enumeration/overwrite attacks
        $extension = $allowedMimes[$mime];
        $imageName = Str::uuid()->toString() . '.' . $extension;
        File::put($fullPath . $imageName, file_get_contents($image));

        return $imageName;
    }
}

if (!function_exists('deleteImage')) {
    /**
     * Delete an image from the public path.
     */
    function deleteImage(?string $image, string $path): void
    {
        if (!$image) {
            return;
        }

        // Sanitise — prevent directory traversal
        $image = basename($image);
        $fullPath = public_path($path . $image);

        if (File::exists($fullPath) && !File::isDirectory($fullPath)) {
            File::delete($fullPath);
        }
    }
}
