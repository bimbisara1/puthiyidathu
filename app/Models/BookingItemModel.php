<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingItemModel extends Model
{
    protected $table         = 'booking_items';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $allowedFields = [
        'booking_id',
        'vazhipad_id',
        'devotee_id',
        'quantity',
        'unit_price',
        'time_slot',
        'item_date',
    ];

    /**
     * Return all booking items for a given booking.
     */
    public function getByBooking(int $bookingId): array
    {
        return $this->where('booking_id', $bookingId)->findAll();
    }

    /**
     * Check whether slots are still available for a vazhipad on a given date.
     *
     * Counts existing booking_items joined with bookings where:
     *   - vazhipad_id matches
     *   - item_date matches
     *   - booking status is 'pending' or 'approved'
     *   - booking_id is not $excludeBookingId (useful when editing an existing booking)
     *
     * Returns true if the count is less than the vazhipad's max_slots_per_day.
     */
    public function checkSlotAvailability(int $vazhipadId, string $date, int $excludeBookingId = 0): bool
    {
        $builder = $this->db->table('booking_items bi')
            ->join('bookings b', 'b.id = bi.booking_id', 'inner')
            ->join('vazhipads v', 'v.id = bi.vazhipad_id', 'inner')
            ->where('bi.vazhipad_id', $vazhipadId)
            ->where('bi.item_date', $date)
            ->whereIn('b.status', ['pending', 'approved']);

        if ($excludeBookingId > 0) {
            $builder->where('bi.booking_id !=', $excludeBookingId);
        }

        $bookedCount = $builder->countAllResults();

        // Fetch max_slots_per_day for this vazhipad
        $vazhipad = $this->db->table('vazhipads')
            ->select('max_slots_per_day')
            ->where('id', $vazhipadId)
            ->get()
            ->getRowArray();

        if (empty($vazhipad)) {
            return false;
        }

        return $bookedCount < (int) $vazhipad['max_slots_per_day'];
    }

    /**
     * Return booking items with their associated offerings for a given booking.
     */
    public function getWithOfferings(int $bookingId): array
    {
        $items = $this->where('booking_id', $bookingId)->findAll();

        if (empty($items)) {
            return [];
        }

        $offeringModel = new BookingItemOfferingModel();

        foreach ($items as &$item) {
            $item['offerings'] = $offeringModel->getByBookingItem((int) $item['id']);
        }

        return $items;
    }
}
