<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // Nakshatra data (Malayalam => English)
        $nakshatras = [
            ['ml' => 'അശ്വതി',       'en' => 'Ashwathi'],
            ['ml' => 'ഭരണി',         'en' => 'Bharani'],
            ['ml' => 'കാർത്തിക',     'en' => 'Karthika'],
            ['ml' => 'രോഹിണി',       'en' => 'Rohini'],
            ['ml' => 'മകയിരം',       'en' => 'Makayiram'],
            ['ml' => 'തിരുവാതിര',    'en' => 'Thiruvathira'],
            ['ml' => 'പുണർതം',       'en' => 'Punartham'],
            ['ml' => 'പൂയം',         'en' => 'Pooyam'],
            ['ml' => 'ആയില്യം',      'en' => 'Ayilyam'],
            ['ml' => 'മകം',          'en' => 'Makam'],
            ['ml' => 'പൂരം',         'en' => 'Pooram'],
            ['ml' => 'ഉത്രം',        'en' => 'Uthram'],
            ['ml' => 'അത്തം',        'en' => 'Atham'],
            ['ml' => 'ചിത്തിര',      'en' => 'Chithira'],
            ['ml' => 'ചോതി',         'en' => 'Chothi'],
            ['ml' => 'വിശാഖം',       'en' => 'Vishakham'],
            ['ml' => 'അനിഴം',        'en' => 'Anizham'],
            ['ml' => 'തൃക്കേട്ട',    'en' => 'Thrikketta'],
            ['ml' => 'മൂലം',         'en' => 'Moolam'],
            ['ml' => 'പൂരാടം',       'en' => 'Pooradam'],
            ['ml' => 'ഉത്രാടം',      'en' => 'Uthradam'],
            ['ml' => 'തിരുവോണം',     'en' => 'Thiruvonam'],
            ['ml' => 'അവിട്ടം',      'en' => 'Avittam'],
            ['ml' => 'ചതയം',         'en' => 'Chathayam'],
            ['ml' => 'പൂരുരുട്ടാതി', 'en' => 'Pooruruttathi'],
            ['ml' => 'ഉത്തൃട്ടാതി',  'en' => 'Uthrattathi'],
            ['ml' => 'രേവതി',        'en' => 'Revathi'],
        ];

        // 20 bookings: user_id 4-13, status mix: 10 approved, 5 pending, 3 rejected, 2 completed
        $bookings = [
            // Approved (10)
            ['ref' => 'BK2024000001', 'user_id' => 4,  'total' => 600.00,  'status' => 'approved',  'date' => '2024-01-15', 'approved_by' => 2, 'approved_at' => '2024-01-15 10:00:00'],
            ['ref' => 'BK2024000002', 'user_id' => 5,  'total' => 800.00,  'status' => 'approved',  'date' => '2024-02-10', 'approved_by' => 3, 'approved_at' => '2024-02-10 11:00:00'],
            ['ref' => 'BK2024000003', 'user_id' => 6,  'total' => 1300.00, 'status' => 'approved',  'date' => '2024-03-05', 'approved_by' => 2, 'approved_at' => '2024-03-05 09:30:00'],
            ['ref' => 'BK2024000004', 'user_id' => 7,  'total' => 500.00,  'status' => 'approved',  'date' => '2024-04-20', 'approved_by' => 3, 'approved_at' => '2024-04-20 08:00:00'],
            ['ref' => 'BK2024000005', 'user_id' => 8,  'total' => 1000.00, 'status' => 'approved',  'date' => '2024-05-12', 'approved_by' => 2, 'approved_at' => '2024-05-12 10:30:00'],
            ['ref' => 'BK2024000006', 'user_id' => 9,  'total' => 750.00,  'status' => 'approved',  'date' => '2024-06-08', 'approved_by' => 3, 'approved_at' => '2024-06-08 09:00:00'],
            ['ref' => 'BK2024000007', 'user_id' => 10, 'total' => 400.00,  'status' => 'approved',  'date' => '2024-07-22', 'approved_by' => 2, 'approved_at' => '2024-07-22 11:00:00'],
            ['ref' => 'BK2024000008', 'user_id' => 11, 'total' => 1500.00, 'status' => 'approved',  'date' => '2024-08-14', 'approved_by' => 3, 'approved_at' => '2024-08-14 08:30:00'],
            ['ref' => 'BK2024000009', 'user_id' => 12, 'total' => 300.00,  'status' => 'approved',  'date' => '2024-09-03', 'approved_by' => 2, 'approved_at' => '2024-09-03 10:00:00'],
            ['ref' => 'BK2024000010', 'user_id' => 13, 'total' => 650.00,  'status' => 'approved',  'date' => '2024-10-18', 'approved_by' => 3, 'approved_at' => '2024-10-18 09:30:00'],
            // Pending (5)
            ['ref' => 'BK2024000011', 'user_id' => 4,  'total' => 500.00,  'status' => 'pending',   'date' => '2024-11-05', 'approved_by' => null, 'approved_at' => null],
            ['ref' => 'BK2024000012', 'user_id' => 5,  'total' => 300.00,  'status' => 'pending',   'date' => '2024-11-20', 'approved_by' => null, 'approved_at' => null],
            ['ref' => 'BK2024000013', 'user_id' => 6,  'total' => 1000.00, 'status' => 'pending',   'date' => '2024-12-01', 'approved_by' => null, 'approved_at' => null],
            ['ref' => 'BK2024000014', 'user_id' => 7,  'total' => 150.00,  'status' => 'pending',   'date' => '2024-12-15', 'approved_by' => null, 'approved_at' => null],
            ['ref' => 'BK2024000015', 'user_id' => 8,  'total' => 750.00,  'status' => 'pending',   'date' => '2025-01-10', 'approved_by' => null, 'approved_at' => null],
            // Rejected (3)
            ['ref' => 'BK2024000016', 'user_id' => 9,  'total' => 500.00,  'status' => 'rejected',  'date' => '2024-08-25', 'approved_by' => 2, 'approved_at' => '2024-08-25 14:00:00'],
            ['ref' => 'BK2024000017', 'user_id' => 10, 'total' => 300.00,  'status' => 'rejected',  'date' => '2024-09-18', 'approved_by' => 3, 'approved_at' => '2024-09-18 15:00:00'],
            ['ref' => 'BK2024000018', 'user_id' => 11, 'total' => 100.00,  'status' => 'rejected',  'date' => '2024-10-05', 'approved_by' => 2, 'approved_at' => '2024-10-05 13:30:00'],
            // Completed (2)
            ['ref' => 'BK2024000019', 'user_id' => 12, 'total' => 2000.00, 'status' => 'completed', 'date' => '2024-03-20', 'approved_by' => 3, 'approved_at' => '2024-03-20 08:00:00'],
            ['ref' => 'BK2024000020', 'user_id' => 13, 'total' => 1500.00, 'status' => 'completed', 'date' => '2024-05-30', 'approved_by' => 2, 'approved_at' => '2024-05-30 09:00:00'],
        ];

        // Vazhipad/devotee combos for booking items
        $itemCombos = [
            ['vazhipad_id' => 1, 'devotee_id' => 1, 'price' => 500.00],
            ['vazhipad_id' => 2, 'devotee_id' => 1, 'price' => 100.00],
            ['vazhipad_id' => 3, 'devotee_id' => 2, 'price' => 300.00],
            ['vazhipad_id' => 4, 'devotee_id' => 1, 'price' => 500.00],
            ['vazhipad_id' => 5, 'devotee_id' => 3, 'price' => 150.00],
            ['vazhipad_id' => 6, 'devotee_id' => 1, 'price' => 200.00],
            ['vazhipad_id' => 7, 'devotee_id' => 2, 'price' => 2000.00],
            ['vazhipad_id' => 8, 'devotee_id' => 2, 'price' => 1000.00],
            ['vazhipad_id' => 9, 'devotee_id' => 2, 'price' => 750.00],
            ['vazhipad_id' => 10, 'devotee_id' => 3, 'price' => 400.00],
            ['vazhipad_id' => 11, 'devotee_id' => 5, 'price' => 600.00],
            ['vazhipad_id' => 12, 'devotee_id' => 2, 'price' => 1500.00],
        ];

        $beneficiaryNames = [
            'Rajan Nair', 'Priya Menon', 'Suresh Kumar', 'Lakshmi Devi',
            'Arun Pillai', 'Meera Krishnan', 'Vijayan Nambiar', 'Santha Varma',
            'Gopalan Thampi', 'Radha Amma', 'Krishnadas', 'Parvathy Amma',
        ];

        $bookingIndex = 0;
        foreach ($bookings as $booking) {
            $this->db->table('bookings')->insert([
                'reference'    => $booking['ref'],
                'user_id'      => $booking['user_id'],
                'total_amount' => $booking['total'],
                'status'       => $booking['status'],
                'booking_date' => $booking['date'],
                'notes'        => null,
                'approved_by'  => $booking['approved_by'],
                'approved_at'  => $booking['approved_at'],
            ]);

            $bookingId = $this->db->insertID();

            // Each booking gets 1-2 booking items (alternating)
            $numItems = ($bookingIndex % 2 === 0) ? 1 : 2;
            for ($i = 0; $i < $numItems; $i++) {
                $combo = $itemCombos[($bookingIndex + $i) % count($itemCombos)];

                $this->db->table('booking_items')->insert([
                    'booking_id'  => $bookingId,
                    'vazhipad_id' => $combo['vazhipad_id'],
                    'devotee_id'  => $combo['devotee_id'],
                    'quantity'    => 1,
                    'unit_price'  => $combo['price'],
                    'time_slot'   => '6:00 AM - 8:00 AM',
                    'item_date'   => $booking['date'],
                ]);

                $bookingItemId = $this->db->insertID();

                // Each booking item gets 3-5 offerings
                $numOfferings = 3 + ($bookingIndex % 3); // 3, 4, or 5
                for ($j = 0; $j < $numOfferings; $j++) {
                    $nakshatra = $nakshatras[($bookingIndex + $i + $j) % count($nakshatras)];
                    $beneficiary = $beneficiaryNames[($bookingIndex + $i + $j) % count($beneficiaryNames)];

                    $this->db->table('booking_item_offerings')->insert([
                        'booking_item_id'  => $bookingItemId,
                        'beneficiary_name' => $beneficiary,
                        'janma_nakshatra'  => $nakshatra['ml'],
                        'nakshatra_en'     => $nakshatra['en'],
                        'offering_date'    => $booking['date'],
                    ]);
                }
            }

            $bookingIndex++;
        }
    }
}
