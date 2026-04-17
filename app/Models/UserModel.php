<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'role_id',
        'name',
        'email',
        'phone',
        'password_hash',
        'profile_photo',
        'is_active',
        'email_verified_at',
        'otp_code',
        'otp_expires_at',
        'reset_token',
        'reset_token_expires_at',
        'failed_attempts',
        'last_login_at',
    ];

    /**
     * Find a user by their email address.
     */
    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Insert a new user and return the new record's ID.
     */
    public function createUser(array $data): int
    {
        $this->insert($data);

        return (int) $this->db->insertID();
    }

    /**
     * Update a user's password and clear any reset token.
     */
    public function updatePassword(int $userId, string $hash): bool
    {
        return $this->update($userId, [
            'password_hash'          => $hash,
            'reset_token'            => null,
            'reset_token_expires_at' => null,
        ]);
    }

    /**
     * Increment the failed login attempt counter by 1.
     */
    public function incrementFailedAttempts(int $userId): void
    {
        $this->db
            ->table($this->table)
            ->where('id', $userId)
            ->set('failed_attempts', 'failed_attempts + 1', false)
            ->update();
    }

    /**
     * Reset failed attempts to 0 and record the current login time.
     */
    public function resetFailedAttempts(int $userId): void
    {
        $this->update($userId, [
            'failed_attempts' => 0,
            'last_login_at'   => date('Y-m-d H:i:s'),
        ]);
    }
}
