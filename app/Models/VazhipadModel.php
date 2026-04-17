<?php

namespace App\Models;

use CodeIgniter\Model;

class VazhipadModel extends Model
{
    protected $table         = 'vazhipads';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name',
        'slug',
        'description',
        'price',
        'timing',
        'image',
        'is_available',
        'max_slots_per_day',
        'sort_order',
    ];

    /**
     * Return all available vazhipads ordered by sort_order.
     */
    public function getAvailable(): array
    {
        return $this->where('is_available', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }

    /**
     * Find a vazhipad by its URL slug.
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }

    /**
     * Search available vazhipads by name (partial match).
     */
    public function searchByName(string $term): array
    {
        return $this->like('name', $term)
                    ->where('is_available', 1)
                    ->findAll();
    }

    /**
     * Return vazhipads with their associated devotee information via a left join.
     */
    public function getWithDevotee(): array
    {
        return $this->db
            ->table('vazhipads v')
            ->select('v.*, d.id AS devotee_id, d.name AS devotee_name, d.slug AS devotee_slug, d.image AS devotee_image')
            ->join('devotee_vazhipads dv', 'dv.vazhipad_id = v.id', 'left')
            ->join('devotees d', 'd.id = dv.devotee_id', 'left')
            ->where('v.is_available', 1)
            ->orderBy('v.sort_order', 'ASC')
            ->get()
            ->getResultArray();
    }
}
