<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table         = 'messages';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'sender_id', 'receiver_id', 'subject',
        'body', 'is_broadcast', 'is_read',
    ];

    protected $validationRules = [
        'subject' => 'required|max_length[255]',
        'body'    => 'required',
    ];

    /**
     * Get all messages for a specific user (direct + broadcasts).
     */
    public function getForUser(int $userId): array
    {
        return $this->select('messages.*, users.name AS sender_name')
                    ->join('users', 'users.id = messages.sender_id', 'left')
                    ->groupStart()
                        ->where('messages.receiver_id', $userId)
                        ->orWhere('messages.is_broadcast', 1)
                    ->groupEnd()
                    ->orderBy('messages.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Count unread messages for a user.
     */
    public function countUnread(int $userId): int
    {
        return $this->groupStart()
                        ->where('receiver_id', $userId)
                        ->orWhere('is_broadcast', 1)
                    ->groupEnd()
                    ->where('is_read', 0)
                    ->countAllResults();
    }

    /**
     * Get all sent messages (admin view).
     */
    public function getSent(): array
    {
        return $this->select('messages.*, u1.name AS sender_name, u2.name AS receiver_name')
                    ->join('users u1', 'u1.id = messages.sender_id', 'left')
                    ->join('users u2', 'u2.id = messages.receiver_id', 'left')
                    ->orderBy('messages.created_at', 'DESC')
                    ->findAll();
    }
}
