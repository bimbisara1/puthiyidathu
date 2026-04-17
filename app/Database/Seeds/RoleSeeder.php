<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'super_admin'],
            ['name' => 'temple_admin'],
            ['name' => 'devotee'],
        ];

        $this->db->table('roles')->insertBatch($data);
    }
}
