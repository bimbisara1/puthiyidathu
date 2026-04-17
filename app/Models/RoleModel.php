<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table         = 'roles';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['name'];

    /**
     * Find a role by its name.
     */
    public function findByName(string $name): ?array
    {
        return $this->where('name', $name)->first();
    }
}
