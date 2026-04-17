<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table         = 'notifications';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $allowedFields = [
        'user_id',
        'type',
        'title',
        'message',
        'link',
        'is_read',
    ];

    /**
     * Return paginated notifications for a user, newest first.
     */
    public function getByUser(int $userId, int $limit = 20, int $offset = 0): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll($limit, $offset);
    }

    /**
     * Return the count of unread notifications for a user.
     */
    public function getUnreadCount(int $userId): int
    {
        return $this->where('user_id', $userId)
                    ->where('is_read', 0)
                    ->countAllResults();
    }

    /**
     * Mark a single notification as read, scoped to the owning user.
     */
    public function markRead(int $id, int $userId): bool
    {
        return $this->db->table($this->table)
            ->where('id', $id)
            ->where('user_id', $userId)
            ->update(['is_read' => 1]);
    }

    /**
     * Mark all notifications for a user as read.
     */
    public function markAllRead(int $userId): bool
    {
        return $this->db->table($this->table)
            ->where('user_id', $userId)
            ->update(['is_read' => 1]);
    }

    /**
     * Create a new notification and return its insert ID.
     */
    public function createNotification(
        int $userId,
        string $type,
        string $title,
        string $message,
        string $link = ''
    ): int {
        $this->insert([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'link'    => $link,
            'is_read' => 0,
        ]);

        return $this->db->insertID();
    }
}
