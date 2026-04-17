<?php

namespace App\Controllers\Admin\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\GalleryModel;

class GalleryAdminController extends BaseController
{
    /**
     * List all albums.
     */
    public function index()
    {
        $galleryModel = new GalleryModel();
        $albums = $galleryModel->db->table('gallery_albums')
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/super/gallery/index', [
            'pageTitle' => 'Gallery',
            'albums'    => $albums,
        ]);
    }

    /**
     * Show create album form.
     */
    public function createAlbum()
    {
        return view('admin/super/gallery/album', [
            'pageTitle' => 'Create Album',
            'album'     => null,
        ]);
    }

    /**
     * Store a new album.
     */
    public function storeAlbum()
    {
        $rules = [
            'title'       => 'required|min_length[2]|max_length[150]',
            'description' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        $slug  = $this->generateSlug($title, 'gallery_albums');

        $db = \Config\Database::connect();
        $db->table('gallery_albums')->insert([
            'title'       => $title,
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
            'is_active'   => (int) ($this->request->getPost('is_active') ?? 1),
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?? 0),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('admin/gallery'))
            ->with('success', 'Album created successfully.');
    }

    /**
     * Show edit album form.
     */
    public function editAlbum(int $id)
    {
        $db = \Config\Database::connect();
        $album = $db->table('gallery_albums')->where('id', $id)->get()->getRowArray();

        if (!$album) {
            return redirect()->to(site_url('admin/gallery'))->with('error', 'Album not found.');
        }

        return view('admin/super/gallery/album', [
            'pageTitle' => 'Edit Album',
            'album'     => $album,
        ]);
    }

    /**
     * Update an album.
     */
    public function updateAlbum(int $id)
    {
        $db = \Config\Database::connect();
        $album = $db->table('gallery_albums')->where('id', $id)->get()->getRowArray();

        if (!$album) {
            return redirect()->to(site_url('admin/gallery'))->with('error', 'Album not found.');
        }

        $rules = [
            'title'       => 'required|min_length[2]|max_length[150]',
            'description' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db->table('gallery_albums')->where('id', $id)->update([
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'is_active'   => (int) ($this->request->getPost('is_active') ?? 1),
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?? 0),
        ]);

        return redirect()->to(site_url('admin/gallery'))
            ->with('success', 'Album updated successfully.');
    }

    /**
     * Delete an album and all its images.
     */
    public function deleteAlbum(int $id)
    {
        $db = \Config\Database::connect();
        $album = $db->table('gallery_albums')->where('id', $id)->get()->getRowArray();

        if (!$album) {
            return redirect()->to(site_url('admin/gallery'))->with('error', 'Album not found.');
        }

        // Delete image files
        $images = $db->table('gallery')->where('album_id', $id)->get()->getResultArray();
        foreach ($images as $image) {
            $filePath = WRITEPATH . 'uploads/' . $image['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Delete gallery records and album
        $db->table('gallery')->where('album_id', $id)->delete();
        $db->table('gallery_albums')->where('id', $id)->delete();

        return redirect()->to(site_url('admin/gallery'))
            ->with('success', 'Album and all images deleted.');
    }

    /**
     * Handle multi-file image upload for an album.
     */
    public function uploadImages(int $albumId)
    {
        $db = \Config\Database::connect();
        $album = $db->table('gallery_albums')->where('id', $albumId)->get()->getRowArray();

        if (!$album) {
            return redirect()->to(site_url('admin/gallery'))->with('error', 'Album not found.');
        }

        $files = $this->request->getFiles();
        $uploaded = 0;

        if (!empty($files['images'])) {
            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH . 'uploads/gallery', $newName);

                    $db->table('gallery')->insert([
                        'album_id'   => $albumId,
                        'type'       => 'image',
                        'file_path'  => 'gallery/' . $newName,
                        'caption'    => '',
                        'sort_order' => 0,
                        'is_active'  => 1,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                    $uploaded++;
                }
            }
        }

        return redirect()->to(site_url('admin/gallery'))
            ->with('success', $uploaded . ' image(s) uploaded successfully.');
    }

    /**
     * Delete a single gallery image.
     */
    public function deleteImage(int $id)
    {
        $db = \Config\Database::connect();
        $image = $db->table('gallery')->where('id', $id)->get()->getRowArray();

        if (!$image) {
            return redirect()->to(site_url('admin/gallery'))->with('error', 'Image not found.');
        }

        // Delete file
        $filePath = WRITEPATH . 'uploads/' . $image['file_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $db->table('gallery')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Image deleted.');
    }

    /**
     * Generate a unique slug for the given table.
     */
    private function generateSlug(string $name, string $table): string
    {
        $slug = url_title(strtolower($name), '-', true);
        $db = \Config\Database::connect();
        $count = $db->table($table)->where('slug', $slug)->countAllResults();
        if ($count > 0) {
            $slug = $slug . '-' . time();
        }
        return $slug;
    }
}
