<?php

namespace App\Models;

use CodeIgniter\Model;

class MonthlyPoojaModel extends Model
{
    protected $table         = 'monthly_poojas';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name',
        'slug',
        'description',
        'schedule',
        'price',
        'is_active',
    ];

    /**
     * Return all active monthly poojas ordered by name.
     */
    public function getActive(): array
    {
        return $this->where('is_active', 1)
                    ->orderBy('name', 'ASC')
                    ->findAll();
    }

    /**
     * Return bookings linked to this monthly pooja.
     *
     * Bookings reference the monthly pooja via the notes field (e.g., "monthly_pooja:{id}")
     * or via a dedicated lookup. This implementation searches the notes field for the
     * pooja reference pattern used at booking creation time.
     */
    public function getSubscriptions(int $poojaId): array
    {
        return $this->db->table('bookings')
            ->where('notes LIKE', '%monthly_pooja:' . $poojaId . '%')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Deactivate a monthly pooja by setting is_active = 0.
     */
    public function deactivate(int $id): bool
    {
        return $this->update($id, ['is_active' => 0]);
    }
}
