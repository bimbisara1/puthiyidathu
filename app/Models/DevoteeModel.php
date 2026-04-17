<?php

namespace App\Models;

use CodeIgniter\Model;

class DevoteeModel extends Model
{
    protected $table         = 'devotees';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'sort_order',
    ];

    /**
     * Return all active devotees ordered by sort_order.
     */
    public function getAvailable(): array
    {
        return $this->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }

    /**
     * Return devotees with their associated vazhipads via a join.
     */
    public function getWithVazhipads(): array
    {
        return $this->db
            ->table('devotees d')
            ->select('d.*, v.id AS vazhipad_id, v.name AS vazhipad_name, v.slug AS vazhipad_slug, v.price AS vazhipad_price')
            ->join('devotee_vazhipads dv', 'dv.devotee_id = d.id', 'left')
            ->join('vazhipads v', 'v.id = dv.vazhipad_id', 'left')
            ->where('d.is_active', 1)
            ->orderBy('d.sort_order', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Find a devotee by their URL slug.
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }

    /**
     * Return a limited number of featured (active) devotees.
     */
    public function getFeatured(int $limit = 6): array
    {
        return $this->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll($limit);
    }
}
