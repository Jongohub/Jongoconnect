<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table         = 'audit_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'user_id', 'action', 'module',
        'record_id', 'description', 'ip_address',
    ];

    /**
     * Write an audit entry. Called from controllers after every CUD operation.
     */
    public function log(
        ?int   $userId,
        string $action,
        string $module,
        ?int   $recordId    = null,
        string $description = '',
        string $ipAddress   = ''
    ): bool {
        return $this->insert([
            'user_id'     => $userId,
            'action'      => strtoupper($action),
            'module'      => $module,
            'record_id'   => $recordId,
            'description' => $description,
            'ip_address'  => $ipAddress ?: \Config\Services::request()->getIPAddress(),
        ]) !== false;
    }

    /**
     * Get logs with user name joined, newest first.
     */
    public function getWithUser(int $limit = 200): array
    {
        return $this->select('audit_logs.*, users.name AS user_name, users.avatar AS user_avatar')
                    ->join('users', 'users.id = audit_logs.user_id', 'left')
                    ->orderBy('audit_logs.created_at', 'DESC')
                    ->findAll($limit);
    }
}
