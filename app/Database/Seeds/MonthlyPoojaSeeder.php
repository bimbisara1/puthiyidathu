<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MonthlyPoojaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name'        => 'Soma Pooja',
                'slug'        => 'soma-pooja',
                'description' => 'Weekly Monday pooja dedicated to Lord Shiva for blessings and spiritual merit.',
                'schedule'    => 'Every Monday',
                'price'       => 500.00,
                'is_active'   => 1,
            ],
            [
                'name'        => 'Pradosha Pooja',
                'slug'        => 'pradosha-pooja',
                'description' => 'Bi-monthly pooja performed on Trayodashi tithi for Lord Shiva\'s blessings.',
                'schedule'    => 'Twice monthly (Trayodashi)',
                'price'       => 750.00,
                'is_active'   => 1,
            ],
            [
                'name'        => 'Ekadashi Pooja',
                'slug'        => 'ekadashi-pooja',
                'description' => 'Bi-monthly pooja on Ekadashi tithi dedicated to Lord Vishnu for liberation and prosperity.',
                'schedule'    => 'Twice monthly (Ekadashi)',
                'price'       => 600.00,
                'is_active'   => 1,
            ],
            [
                'name'        => 'Amavasya Pooja',
                'slug'        => 'amavasya-pooja',
                'description' => 'Monthly new moon day pooja for ancestral blessings and spiritual purification.',
                'schedule'    => 'Monthly (New Moon day)',
                'price'       => 1000.00,
                'is_active'   => 1,
            ],
        ];

        $this->db->table('monthly_poojas')->insertBatch($data);
    }
}
