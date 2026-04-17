<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $hashedPassword = password_hash('Password1!', PASSWORD_BCRYPT);
        $now            = date('Y-m-d H:i:s');

        $data = [
            // Super Admin (role_id = 1)
            [
                'role_id'           => 1,
                'name'              => 'Super Admin',
                'email'             => 'superadmin@temple.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            // Temple Admins (role_id = 2)
            [
                'role_id'           => 2,
                'name'              => 'Temple Admin One',
                'email'             => 'admin1@temple.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            [
                'role_id'           => 2,
                'name'              => 'Temple Admin Two',
                'email'             => 'admin2@temple.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            // Devotees (role_id = 3)
            [
                'role_id'           => 3,
                'name'              => 'Devotee User 1',
                'email'             => 'devotee1@example.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            [
                'role_id'           => 3,
                'name'              => 'Devotee User 2',
                'email'             => 'devotee2@example.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            [
                'role_id'           => 3,
                'name'              => 'Devotee User 3',
                'email'             => 'devotee3@example.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            [
                'role_id'           => 3,
                'name'              => 'Devotee User 4',
                'email'             => 'devotee4@example.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            [
                'role_id'           => 3,
                'name'              => 'Devotee User 5',
                'email'             => 'devotee5@example.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            [
                'role_id'           => 3,
                'name'              => 'Devotee User 6',
                'email'             => 'devotee6@example.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            [
                'role_id'           => 3,
                'name'              => 'Devotee User 7',
                'email'             => 'devotee7@example.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            [
                'role_id'           => 3,
                'name'              => 'Devotee User 8',
                'email'             => 'devotee8@example.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            [
                'role_id'           => 3,
                'name'              => 'Devotee User 9',
                'email'             => 'devotee9@example.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
            [
                'role_id'           => 3,
                'name'              => 'Devotee User 10',
                'email'             => 'devotee10@example.com',
                'phone'             => null,
                'password_hash'     => $hashedPassword,
                'profile_photo'     => null,
                'is_active'         => 1,
                'email_verified_at' => $now,
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
