<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingItemOfferingModel extends Model
{
    protected $table         = 'booking_item_offerings';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $allowedFields = [
        'booking_item_id',
        'beneficiary_name',
        'janma_nakshatra',
        'nakshatra_en',
        'offering_date',
    ];

    /**
     * Return all offerings for a given booking item.
     */
    public function getByBookingItem(int $bookingItemId): array
    {
        return $this->where('booking_item_id', $bookingItemId)->findAll();
    }

    /**
     * Insert a batch of offerings for a booking item.
     *
     * Each entry in $offerings should be an associative array with keys:
     *   beneficiary_name, janma_nakshatra, nakshatra_en, offering_date
     */
    public function createOfferings(int $bookingItemId, array $offerings): void
    {
        if (empty($offerings)) {
            return;
        }

        $rows = [];
        $now  = date('Y-m-d H:i:s');

        foreach ($offerings as $offering) {
            $rows[] = [
                'booking_item_id'  => $bookingItemId,
                'beneficiary_name' => $offering['beneficiary_name'],
                'janma_nakshatra'  => $offering['janma_nakshatra'],
                'nakshatra_en'     => $offering['nakshatra_en'],
                'offering_date'    => $offering['offering_date'],
                'created_at'       => $now,
            ];
        }

        $this->db->table($this->table)->insertBatch($rows);
    }

    /**
     * Delete all offerings associated with a booking item.
     */
    public function deleteByBookingItem(int $bookingItemId): void
    {
        $this->where('booking_item_id', $bookingItemId)->delete();
    }
}
