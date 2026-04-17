<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'reference',
        'user_id',
        'total_amount',
        'status',
        'booking_date',
        'notes',
        'approved_by',
        'approved_at',
    ];

    /**
     * Return paginated bookings for a specific user, newest first.
     */
    public function getByUser(int $userId, int $limit = 10, int $offset = 0): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll($limit, $offset);
    }

    /**
     * Return all pending bookings ordered by creation time (oldest first).
     */
    public function getPending(): array
    {
        return $this->where('status', 'pending')
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Return bookings whose booking_date falls within the given range.
     *
     * Optional $filters keys:
     *   - 'status' (string)  — filter by booking status
     *   - 'user_id' (int)    — filter by user
     */
    public function getByDateRange(string $from, string $to, array $filters = []): array
    {
        $builder = $this->where('booking_date >=', $from)
                        ->where('booking_date <=', $to);

        if (!empty($filters['status'])) {
            $builder->where('status', $filters['status']);
        }

        if (!empty($filters['user_id'])) {
            $builder->where('user_id', (int) $filters['user_id']);
        }

        return $builder->orderBy('booking_date', 'ASC')->findAll();
    }

    /**
     * Update the status of a booking and optionally record who approved it.
     */
    public function updateStatus(int $id, string $status, ?int $approvedBy = null): bool
    {
        $data = ['status' => $status];

        if ($approvedBy !== null) {
            $data['approved_by'] = $approvedBy;
            $data['approved_at'] = date('Y-m-d H:i:s');
        }

        return $this->update($id, $data);
    }

    /**
     * Generate a unique booking reference in the format BK{YEAR}{6-digit-count}.
     *
     * Example: BK2024000001
     */
    public function generateReference(): string
    {
        $year = date('Y');

        // Count all bookings for the current year to derive the sequence number.
        $count = $this->db
            ->table($this->table)
            ->where("YEAR(created_at)", $year)
            ->countAllResults();

        $sequence = str_pad((string) ($count + 1), 6, '0', STR_PAD_LEFT);

        return 'BK' . $year . $sequence;
    }
}
