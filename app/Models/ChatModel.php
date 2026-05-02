<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatModel extends Model
{
    protected $table         = 'chats';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'sender_id', 'receiver_id', 'message', 'is_read',
    ];

    protected $validationRules = [
        'message' => 'required|max_length[2000]',
    ];

    /**
     * Get full conversation between two users, ordered oldest first.
     */
    public function getConversation(int $userA, int $userB): array
    {
        return $this->groupStart()
                        ->where('sender_id', $userA)->where('receiver_id', $userB)
                    ->groupEnd()
                    ->orGroupStart()
                        ->where('sender_id', $userB)->where('receiver_id', $userA)
                    ->groupEnd()
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Get messages after a given ID (for AJAX polling).
     */
    public function getNewMessages(int $userA, int $userB, int $lastId): array
    {
        return $this->groupStart()
                        ->where('sender_id', $userA)->where('receiver_id', $userB)
                    ->groupEnd()
                    ->orGroupStart()
                        ->where('sender_id', $userB)->where('receiver_id', $userA)
                    ->groupEnd()
                    ->where('id >', $lastId)
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Get list of users the given user has chatted with,
     * with the latest message per conversation.
     */
    public function getConversationList(int $userId): array
    {
        $db = \Config\Database::connect();

        return $db->query("
            SELECT u.id, u.name, u.department, u.avatar,
                   c.message AS last_message, c.created_at AS last_at,
                   SUM(c.is_read = 0 AND c.receiver_id = ?) AS unread_count
            FROM chats c
            JOIN users u ON u.id = IF(c.sender_id = ?, c.receiver_id, c.sender_id)
            WHERE c.sender_id = ? OR c.receiver_id = ?
            GROUP BY u.id
            ORDER BY last_at DESC
        ", [$userId, $userId, $userId, $userId])->getResultArray();
    }

    /**
     * Mark all messages from sender to receiver as read.
     */
    public function markRead(int $senderId, int $receiverId): bool
    {
        return $this->set('is_read', 1)
                    ->where('sender_id', $senderId)
                    ->where('receiver_id', $receiverId)
                    ->update();
    }
}
