<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table         = 'gallery';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $allowedFields = [
        'album_id',
        'type',
        'file_path',
        'caption',
        'sort_order',
        'is_active',
    ];

    /**
     * Return all active gallery albums ordered by sort_order.
     */
    public function getAlbums(): array
    {
        return $this->db->table('gallery_albums')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Return all active gallery items for a given album, ordered by sort_order.
     */
    public function getByAlbum(int $albumId): array
    {
        return $this->where('album_id', $albumId)
                    ->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }

    /**
     * Find a gallery album by its slug.
     *
     * Returns the album row as an associative array, or null if not found.
     */
    public function findAlbumBySlug(string $slug): ?array
    {
        $result = $this->db->table('gallery_albums')
            ->where('slug', $slug)
            ->get()
            ->getRowArray();

        return $result ?: null;
    }

    /**
     * Return the most recently added active gallery items.
     */
    public function getRecent(int $limit = 8): array
    {
        return $this->where('is_active', 1)
                    ->orderBy('created_at', 'DESC')
                    ->findAll($limit);
    }
}
