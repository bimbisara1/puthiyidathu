<?php

namespace App\Models;

use CodeIgniter\Model;

class DonationModel extends Model
{
    protected $table         = 'donations';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'reference',
        'user_id',
        'donor_name',
        'donor_email',
        'donor_phone',
        'amount',
        'purpose',
        'status',
        'payment_gateway',
        'gateway_transaction_id',
    ];

    /**
     * Return paginated donations for a specific user, newest first.
     */
    public function getByUser(int $userId, int $limit = 10, int $offset = 0): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll($limit, $offset);
    }

    /**
     * Return donations whose created_at falls within the given date range.
     *
     * Optional $filters keys:
     *   - 'status'  (string) — filter by donation status
     *   - 'purpose' (string) — filter by purpose
     */
    public function getByDateRange(string $from, string $to, array $filters = []): array
    {
        $builder = $this->where('created_at >=', $from)
                        ->where('created_at <=', $to);

        if (!empty($filters['status'])) {
            $builder->where('status', $filters['status']);
        }

        if (!empty($filters['purpose'])) {
            $builder->where('purpose', $filters['purpose']);
        }

        return $builder->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Update the status of a donation and optionally record the gateway transaction ID.
     */
    public function updateStatus(int $id, string $status, ?string $transactionId = null): bool
    {
        $data = ['status' => $status];

        if ($transactionId !== null) {
            $data['gateway_transaction_id'] = $transactionId;
        }

        return $this->update($id, $data);
    }

    /**
     * Generate a unique donation reference in the format DN{YEAR}{6-digit-count}.
     *
     * Example: DN2024000001
     */
    public function generateReference(): string
    {
        $year = date('Y');

        $count = $this->db
            ->table($this->table)
            ->where("YEAR(created_at)", $year)
            ->countAllResults();

        $sequence = str_pad((string) ($count + 1), 6, '0', STR_PAD_LEFT);

        return 'DN' . $year . $sequence;
    }
}
