<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;

    protected $allowedFields = [
        'name', 'email', 'password', 'role',
        'phone', 'address', 'department', 'avatar', 'is_active',
    ];

    protected $validationRules = [
        'name'  => 'required|min_length[2]|max_length[100]',
        'email' => 'required|valid_email|max_length[150]',
        'role'  => 'required|in_list[admin,user]',
    ];

    protected $validationMessages = [
        'email' => ['required' => 'Email is required.', 'valid_email' => 'Enter a valid email.'],
    ];

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Hash password only when it is present and not already hashed.
     */
    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password']) && ! empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        } else {
            // Remove empty password from update payload so it isn't overwritten
            unset($data['data']['password']);
        }
        return $data;
    }

    /** Find user by email (for login). */
    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    /** Return all active users except the given ID. */
    public function getActiveUsersExcept(int $excludeId): array
    {
        return $this->where('is_active', 1)
                    ->where('id !=', $excludeId)
                    ->findAll();
    }
}
