<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table         = 'admins';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id',
        'assigned_scope',
        'created_by',
    ];

    /**
     * Return all temple admins joined with their user records.
     *
     * Filters by users.role_id = 2 (temple_admin role).
     */
    public function getTempleAdmins(): array
    {
        return $this->db->table('admins a')
            ->select('a.id, a.user_id, a.assigned_scope, a.created_by, a.created_at, u.name, u.email, u.phone, u.is_active, u.last_login_at')
            ->join('users u', 'u.id = a.user_id', 'inner')
            ->where('u.role_id', 2)
            ->orderBy('u.name', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Deactivate a user account by setting users.is_active = 0.
     */
    public function deactivate(int $userId): bool
    {
        return $this->db->table('users')
            ->where('id', $userId)
            ->update(['is_active' => 0]);
    }

    /**
     * Find an admin record by user_id.
     *
     * Returns the row as an associative array, or null if not found.
     */
    public function getByUserId(int $userId): ?array
    {
        $result = $this->where('user_id', $userId)->first();

        return $result ?: null;
    }
}
