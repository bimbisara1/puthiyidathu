<?php

/**
 * Upload Helper
 *
 * Secure file-upload utilities for the Puthiyidathu Maha Ganapathi Kshethram website.
 */

if (! function_exists('upload_image')) {
    /**
     * Handle a single image upload from a form input.
     *
     * Validates MIME type, file size, and dangerous extensions before storing
     * the file under WRITEPATH . 'uploads/' . $category . '/'.
     *
     * @param string $inputName The HTML input[name] attribute of the file field.
     * @param string $category  Sub-directory under uploads/ (e.g. 'gallery', 'profiles').
     *
     * @return array{success: bool, path: string, error: string}
     *               On success: ['success' => true,  'path'  => 'category/filename.ext', 'error' => '']
     *               On failure: ['success' => false, 'path'  => '',                      'error' => 'reason']
     */
    function upload_image(string $inputName, string $category = 'general'): array
    {
        /** @var \CodeIgniter\HTTP\IncomingRequest $request */
        $request = service('request');

        $file = $request->getFile($inputName);

        // No file uploaded or upload failed at the PHP level.
        if ($file === null || ! $file->isValid()) {
            $error = ($file !== null) ? $file->getErrorString() : 'No file was uploaded.';

            return ['success' => false, 'path' => '', 'error' => $error];
        }

        // --- Extension block-list (regardless of MIME type) ---
        $blockedExtensions = ['php', 'phtml', 'phar', 'exe', 'sh', 'bat', 'cmd', 'js', 'py'];
        $extension         = strtolower($file->getExtension());

        if (in_array($extension, $blockedExtensions, true)) {
            return [
                'success' => false,
                'path'    => '',
                'error'   => 'File type "' . $extension . '" is not allowed.',
            ];
        }

        // --- MIME type allow-list ---
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $mimeType     = $file->getMimeType();

        if (! in_array($mimeType, $allowedMimes, true)) {
            return [
                'success' => false,
                'path'    => '',
                'error'   => 'Invalid file type. Only JPEG, PNG, WebP, and GIF images are allowed.',
            ];
        }

        // --- File size limit: 5 MB ---
        $maxBytes = 5 * 1024 * 1024;

        if ($file->getSize() > $maxBytes) {
            return [
                'success' => false,
                'path'    => '',
                'error'   => 'File size exceeds the 5 MB limit.',
            ];
        }

        // --- Generate a unique filename and move the file ---
        $filename    = uniqid('', true) . '.' . $extension;
        $destination = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . $category;

        if (! is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        if (! $file->move($destination, $filename)) {
            return [
                'success' => false,
                'path'    => '',
                'error'   => 'Failed to save the uploaded file.',
            ];
        }

        return [
            'success' => true,
            'path'    => $category . '/' . $filename,
            'error'   => '',
        ];
    }
}
