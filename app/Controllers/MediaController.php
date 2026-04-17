<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * MediaController
 *
 * Serves uploaded media files from the writable/uploads/ directory.
 * Handles path sanitisation, MIME detection, and cache headers.
 */
class MediaController extends BaseController
{
    /**
     * Serve an uploaded file by its relative path under writable/uploads/.
     *
     * @param string $path URL-encoded relative path (e.g. "gallery/abc123.jpg")
     *
     * @return ResponseInterface
     */
    public function serve(string $path): ResponseInterface
    {
        // Decode percent-encoded characters in the path.
        $path = urldecode($path);

        // Sanitise: reject directory traversal and absolute paths.
        if (str_contains($path, '..') || str_starts_with($path, '/')) {
            return $this->response->setStatusCode(400, 'Bad Request')
                ->setBody('Invalid path.');
        }

        // Build the full filesystem path.
        $fullPath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);

        // Return 404 if the file does not exist or is not a regular file.
        if (! is_file($fullPath)) {
            return $this->response->setStatusCode(404, 'Not Found')
                ->setBody('File not found.');
        }

        // Detect MIME type — prefer finfo, fall back to mime_content_type().
        if (function_exists('finfo_open')) {
            $finfo    = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $fullPath);
            finfo_close($finfo);
        } elseif (function_exists('mime_content_type')) {
            $mimeType = mime_content_type($fullPath);
        } else {
            $mimeType = 'application/octet-stream';
        }

        // Set caching and content-type headers, then stream the file.
        return $this->response
            ->setHeader('Cache-Control', 'public, max-age=604800')
            ->setContentType($mimeType)
            ->setBody(file_get_contents($fullPath));
    }
}
