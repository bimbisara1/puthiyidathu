<?php

namespace App\Controllers\Gallery;

use App\Controllers\BaseController;
use App\Models\GalleryModel;

/**
 * GalleryController
 *
 * Handles the public gallery:
 *   - Album listing page
 *   - Album detail page with lightbox-enabled images and videos
 */
class GalleryController extends BaseController
{
    /**
     * GET /gallery
     *
     * Display all active albums with image count for each.
     */
    public function index(): string
    {
        helper(['url', 'temple']);

        $galleryModel = new GalleryModel();
        $albums       = $galleryModel->getAlbums();

        // Count images for each album
        foreach ($albums as &$album) {
            $album['image_count'] = $galleryModel->where('album_id', $album['id'])
                ->where('is_active', 1)
                ->countAllResults();
        }
        unset($album);

        $data = [
            'pageTitle'       => 'Gallery',
            'metaDescription' => 'Browse photo albums from Puthiyidathu Maha Ganapathi Kshethram.',
            'albums'          => $albums,
        ];

        return view('public/gallery/index', $data);
    }

    /**
     * GET /gallery/{slug}
     *
     * Display a single album with all its images and videos.
     * Returns 404 if album not found.
     */
    public function album(string $slug): string
    {
        helper(['url', 'temple']);

        $galleryModel = new GalleryModel();
        $album        = $galleryModel->findAlbumBySlug($slug);

        if (! $album) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Album "' . esc($slug) . '" not found.'
            );
        }

        $images = $galleryModel->getByAlbum((int) $album['id']);

        $data = [
            'pageTitle'       => esc($album['name']) . ' — Gallery',
            'metaDescription' => esc($album['description'] ?? 'View photos from ' . $album['name']),
            'album'           => $album,
            'images'          => $images,
        ];

        return view('public/gallery/album', $data);
    }
}
