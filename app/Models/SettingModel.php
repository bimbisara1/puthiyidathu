<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table         = 'settings';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'key',
        'value',
        'group',
    ];

    /**
     * Return the value for a given setting key, or $default if not found.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $row = $this->db->table($this->table)
            ->select('value')
            ->where('key', $key)
            ->get()
            ->getRowArray();

        return $row !== null ? $row['value'] : $default;
    }

    /**
     * Update an existing setting or insert it if it does not exist.
     */
    public function setValue(string $key, mixed $value): bool
    {
        $existing = $this->db->table($this->table)
            ->where('key', $key)
            ->get()
            ->getRowArray();

        if ($existing !== null) {
            return $this->db->table($this->table)
                ->where('key', $key)
                ->update(['value' => $value]);
        }

        return $this->db->table($this->table)
            ->insert(['key' => $key, 'value' => $value]);
    }

    /**
     * Return all settings as a key => value associative array.
     */
    public function getAll(): array
    {
        $rows = $this->db->table($this->table)
            ->select('key, value')
            ->get()
            ->getResultArray();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['key']] = $row['value'];
        }

        return $result;
    }

    /**
     * Return all settings belonging to a group as a key => value associative array.
     */
    public function getGroup(string $group): array
    {
        $rows = $this->db->table($this->table)
            ->select('key, value')
            ->where('group', $group)
            ->get()
            ->getResultArray();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['key']] = $row['value'];
        }

        return $result;
    }
}
