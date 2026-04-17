<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $albums = [
            [
                'name'        => 'Festival Celebrations',
                'slug'        => 'festival-celebrations',
                'cover_image' => null,
                'sort_order'  => 1,
                'is_active'   => 1,
            ],
            [
                'name'        => 'Temple Architecture',
                'slug'        => 'temple-architecture',
                'cover_image' => null,
                'sort_order'  => 2,
                'is_active'   => 1,
            ],
            [
                'name'        => 'Daily Poojas',
                'slug'        => 'daily-poojas',
                'cover_image' => null,
                'sort_order'  => 3,
                'is_active'   => 1,
            ],
            [
                'name'        => 'Special Events',
                'slug'        => 'special-events',
                'cover_image' => null,
                'sort_order'  => 4,
                'is_active'   => 1,
            ],
        ];

        $imageIndex = 1;
        foreach ($albums as $album) {
            $this->db->table('gallery_albums')->insert($album);
            $albumId = $this->db->insertID();

            // 6 gallery items per album
            for ($i = 0; $i < 6; $i++) {
                $this->db->table('gallery')->insert([
                    'album_id'   => $albumId,
                    'type'       => 'image',
                    'file_path'  => 'gallery/placeholder-' . $imageIndex . '.jpg',
                    'caption'    => null,
                    'sort_order' => $i + 1,
                    'is_active'  => 1,
                ]);
                $imageIndex++;
            }
        }
    }
}
