<?php

namespace App\Models;

use CodeIgniter\Model;

class DevoteeVazhipadModel extends Model
{
    protected $table         = 'devotee_vazhipads';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'devotee_id',
        'vazhipad_id',
    ];

    /**
     * Return all vazhipad assignments for a given devotee.
     */
    public function getByDevotee(int $devoteeId): array
    {
        return $this->where('devotee_id', $devoteeId)->findAll();
    }

    /**
     * Return all devotee assignments for a given vazhipad.
     */
    public function getByVazhipad(int $vazhipadId): array
    {
        return $this->where('vazhipad_id', $vazhipadId)->findAll();
    }

    /**
     * Replace all vazhipad assignments for a devotee with the provided list.
     *
     * Deletes existing rows for the devotee then inserts the new set in a
     * single batch operation.
     */
    public function syncAssignments(int $devoteeId, array $vazhipadIds): void
    {
        // Remove all current assignments for this devotee.
        $this->where('devotee_id', $devoteeId)->delete();

        if (empty($vazhipadIds)) {
            return;
        }

        $rows = array_map(
            static fn(int $vazhipadId): array => [
                'devotee_id'  => $devoteeId,
                'vazhipad_id' => $vazhipadId,
            ],
            $vazhipadIds
        );

        $this->insertBatch($rows);
    }
}
