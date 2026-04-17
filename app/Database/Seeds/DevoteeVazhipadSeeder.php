<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DevoteeVazhipadSeeder extends Seeder
{
    public function run(): void
    {
        // Mapping: devotee_id => [vazhipad_ids]
        // Maha Ganapathi (1): vazhipads 1,2,3,4,5,6
        // Shiva (2): vazhipads 3,7,8,9,12
        // Devi Parvathi (3): vazhipads 2,5,10
        // Subramanya (4): vazhipads 2,4,9
        // Vishnu (5): vazhipads 2,11,6
        // Brahma (6): vazhipads 2,4

        $assignments = [
            1 => [1, 2, 3, 4, 5, 6],
            2 => [3, 7, 8, 9, 12],
            3 => [2, 5, 10],
            4 => [2, 4, 9],
            5 => [2, 11, 6],
            6 => [2, 4],
        ];

        $data = [];
        foreach ($assignments as $devoteeId => $vazhipadIds) {
            foreach ($vazhipadIds as $vazhipadId) {
                $data[] = [
                    'devotee_id'  => $devoteeId,
                    'vazhipad_id' => $vazhipadId,
                ];
            }
        }

        $this->db->table('devotee_vazhipads')->insertBatch($data);
    }
}
