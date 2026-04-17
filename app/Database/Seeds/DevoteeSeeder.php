<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DevoteeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name'        => 'Maha Ganapathi',
                'slug'        => 'maha-ganapathi',
                'description' => 'Lord of beginnings and remover of obstacles',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Shiva',
                'slug'        => 'shiva',
                'description' => 'The destroyer and transformer',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 2,
            ],
            [
                'name'        => 'Devi Parvathi',
                'slug'        => 'devi-parvathi',
                'description' => 'The divine mother goddess',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 3,
            ],
            [
                'name'        => 'Subramanya',
                'slug'        => 'subramanya',
                'description' => 'God of war and victory',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 4,
            ],
            [
                'name'        => 'Vishnu',
                'slug'        => 'vishnu',
                'description' => 'The preserver of the universe',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 5,
            ],
            [
                'name'        => 'Brahma',
                'slug'        => 'brahma',
                'description' => 'The creator of the universe',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 6,
            ],
        ];

        $this->db->table('devotees')->insertBatch($data);
    }
}
