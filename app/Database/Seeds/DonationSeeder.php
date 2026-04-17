<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        $purposes = [
            'Temple Renovation',
            'Festival Celebration',
            'Daily Pooja',
            'Annadanam',
            'General Donation',
        ];

        $amounts = [100.00, 500.00, 1000.00, 2500.00, 5000.00];

        $donorNames = [
            'Rajan Nair',
            'Priya Menon',
            'Suresh Kumar',
            'Lakshmi Devi',
            'Arun Pillai',
            'Meera Krishnan',
            'Vijayan Nambiar',
            'Santha Varma',
            'Gopalan Thampi',
            'Radha Amma',
            'Anonymous Devotee',
        ];

        // 15 donations: 8 completed, 4 pending, 2 failed, 1 refunded
        // Mix of user_id (4-13) and null (anonymous)
        $donations = [
            // Completed (8)
            ['ref' => 'DN2024000001', 'user_id' => 4,    'donor' => 'Rajan Nair',       'email' => 'devotee1@example.com', 'amount' => 1000.00, 'purpose' => 'Temple Renovation',    'status' => 'completed', 'date' => '2024-01-10'],
            ['ref' => 'DN2024000002', 'user_id' => 5,    'donor' => 'Priya Menon',       'email' => 'devotee2@example.com', 'amount' => 500.00,  'purpose' => 'Festival Celebration', 'status' => 'completed', 'date' => '2024-02-14'],
            ['ref' => 'DN2024000003', 'user_id' => 6,    'donor' => 'Suresh Kumar',      'email' => 'devotee3@example.com', 'amount' => 2500.00, 'purpose' => 'Annadanam',            'status' => 'completed', 'date' => '2024-03-08'],
            ['ref' => 'DN2024000004', 'user_id' => null, 'donor' => 'Anonymous Devotee', 'email' => null,                   'amount' => 100.00,  'purpose' => 'General Donation',     'status' => 'completed', 'date' => '2024-04-01'],
            ['ref' => 'DN2024000005', 'user_id' => 7,    'donor' => 'Lakshmi Devi',      'email' => 'devotee4@example.com', 'amount' => 5000.00, 'purpose' => 'Temple Renovation',    'status' => 'completed', 'date' => '2024-05-20'],
            ['ref' => 'DN2024000006', 'user_id' => 8,    'donor' => 'Arun Pillai',       'email' => 'devotee5@example.com', 'amount' => 1000.00, 'purpose' => 'Daily Pooja',          'status' => 'completed', 'date' => '2024-06-15'],
            ['ref' => 'DN2024000007', 'user_id' => null, 'donor' => 'Anonymous Devotee', 'email' => null,                   'amount' => 500.00,  'purpose' => 'Festival Celebration', 'status' => 'completed', 'date' => '2024-07-04'],
            ['ref' => 'DN2024000008', 'user_id' => 9,    'donor' => 'Meera Krishnan',    'email' => 'devotee6@example.com', 'amount' => 2500.00, 'purpose' => 'Annadanam',            'status' => 'completed', 'date' => '2024-08-10'],
            // Pending (4)
            ['ref' => 'DN2024000009', 'user_id' => 10,   'donor' => 'Vijayan Nambiar',   'email' => 'devotee7@example.com', 'amount' => 1000.00, 'purpose' => 'Temple Renovation',    'status' => 'pending',   'date' => '2024-11-01'],
            ['ref' => 'DN2024000010', 'user_id' => 11,   'donor' => 'Santha Varma',      'email' => 'devotee8@example.com', 'amount' => 500.00,  'purpose' => 'General Donation',     'status' => 'pending',   'date' => '2024-11-15'],
            ['ref' => 'DN2024000011', 'user_id' => null, 'donor' => 'Anonymous Devotee', 'email' => null,                   'amount' => 100.00,  'purpose' => 'Daily Pooja',          'status' => 'pending',   'date' => '2024-12-05'],
            ['ref' => 'DN2024000012', 'user_id' => 12,   'donor' => 'Gopalan Thampi',    'email' => 'devotee9@example.com', 'amount' => 2500.00, 'purpose' => 'Festival Celebration', 'status' => 'pending',   'date' => '2025-01-08'],
            // Failed (2)
            ['ref' => 'DN2024000013', 'user_id' => 13,   'donor' => 'Radha Amma',        'email' => 'devotee10@example.com','amount' => 1000.00, 'purpose' => 'Temple Renovation',    'status' => 'failed',    'date' => '2024-09-12'],
            ['ref' => 'DN2024000014', 'user_id' => 4,    'donor' => 'Rajan Nair',        'email' => 'devotee1@example.com', 'amount' => 500.00,  'purpose' => 'Annadanam',            'status' => 'failed',    'date' => '2024-10-22'],
            // Refunded (1)
            ['ref' => 'DN2024000015', 'user_id' => 5,    'donor' => 'Priya Menon',       'email' => 'devotee2@example.com', 'amount' => 5000.00, 'purpose' => 'Temple Renovation',    'status' => 'refunded',  'date' => '2024-07-30'],
        ];

        $data = [];
        foreach ($donations as $donation) {
            $data[] = [
                'reference'              => $donation['ref'],
                'user_id'                => $donation['user_id'],
                'donor_name'             => $donation['donor'],
                'donor_email'            => $donation['email'],
                'donor_phone'            => null,
                'amount'                 => $donation['amount'],
                'purpose'                => $donation['purpose'],
                'status'                 => $donation['status'],
                'payment_gateway'        => 'razorpay',
                'gateway_transaction_id' => null,
            ];
        }

        $this->db->table('donations')->insertBatch($data);
    }
}
