<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table         = 'notifications';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'user_id', 'title', 'message', 'type', 'is_read',
    ];

    protected $validationRules = [
        'title'   => 'required|max_length[255]',
        'message' => 'required',
        'type'    => 'required|in_list[info,success,warning,danger]',
    ];

    /**
     * Get dismissed notification IDs for a user.
     */
    private function getDismissedIds(int $userId): array
    {
        $db = \Config\Database::connect();
        $rows = $db->table('notification_dismissals')
                   ->select('notification_id')
                   ->where('user_id', $userId)
                   ->get()->getResultArray();
        return array_column($rows, 'notification_id') ?: [0];
    }

    /**
     * Get unread notifications for a user, excluding dismissed broadcasts.
     */
    public function getForUser(int $userId): array
    {
        $dismissed = $this->getDismissedIds($userId);

        return $this->groupStart()
                        ->where('user_id', $userId)
                        ->orWhere('user_id IS NULL')
                    ->groupEnd()
                    ->where('is_read', 0)
                    ->whereNotIn('id', $dismissed)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Count unread notifications for a user (excluding dismissed).
     */
    public function countUnread(int $userId): int
    {
        $dismissed = $this->getDismissedIds($userId);

        return $this->groupStart()
                        ->where('user_id', $userId)
                        ->orWhere('user_id IS NULL')
                    ->groupEnd()
                    ->where('is_read', 0)
                    ->whereNotIn('id', $dismissed)
                    ->countAllResults();
    }

    /**
     * Mark a single notification as read for a user.
     * Broadcasts get a dismissal record; direct notifications get is_read = 1.
     */
    public function markRead(int $id, int $userId): bool
    {
        $notif = $this->find($id);
        if (! $notif) return false;

        if (is_null($notif['user_id'])) {
            return $this->dismiss($id, $userId);
        }

        return $this->set('is_read', 1)
                    ->where('id', $id)
                    ->where('user_id', $userId)
                    ->update();
    }

    /**
     * Mark all notifications as read for a user.
     */
    public function markAllRead(int $userId): bool
    {
        // Mark direct notifications
        $this->set('is_read', 1)
             ->where('user_id', $userId)
             ->where('is_read', 0)
             ->update();

        // Dismiss all unread broadcasts not yet dismissed
        $dismissed = $this->getDismissedIds($userId);
        $broadcasts = $this->select('id')
                           ->where('user_id IS NULL')
                           ->where('is_read', 0)
                           ->whereNotIn('id', $dismissed)
                           ->findAll();

        foreach ($broadcasts as $b) {
            $this->dismiss($b['id'], $userId);
        }

        return true;
    }

    /**
     * Delete a single notification for a user.
     * Broadcasts get dismissed; direct notifications get deleted.
     */
    public function deleteForUser(int $id, int $userId): bool
    {
        $notif = $this->find($id);
        if (! $notif) return false;

        if (is_null($notif['user_id'])) {
            return $this->dismiss($id, $userId);
        }

        return $this->where('id', $id)
                    ->where('user_id', $userId)
                    ->delete();
    }

    /**
     * Clear all notifications for a user.
     */
    public function clearAllForUser(int $userId): bool
    {
        // Delete direct notifications
        $this->where('user_id', $userId)->delete();

        // Dismiss all broadcasts not yet dismissed
        $dismissed  = $this->getDismissedIds($userId);
        $broadcasts = $this->select('id')
                           ->where('user_id IS NULL')
                           ->whereNotIn('id', $dismissed)
                           ->findAll();

        foreach ($broadcasts as $b) {
            $this->dismiss($b['id'], $userId);
        }

        return true;
    }

    /**
     * Record a per-user dismissal for a broadcast notification.
     */
    private function dismiss(int $notifId, int $userId): bool
    {
        $db = \Config\Database::connect();
        $exists = $db->table('notification_dismissals')
                     ->where('user_id', $userId)
                     ->where('notification_id', $notifId)
                     ->countAllResults();
        if ($exists) return true;

        return $db->table('notification_dismissals')->insert([
            'user_id'         => $userId,
            'notification_id' => $notifId,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
    }
}
