<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\MessageModel;
use App\Models\NotificationModel;
use App\Models\AuditLogModel;
use App\Models\DepartmentModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $userModel         = new UserModel();
        $messageModel      = new MessageModel();
        $notificationModel = new NotificationModel();
        $auditModel        = new AuditLogModel();
        $deptModel         = new DepartmentModel();

        $userId = session()->get('user_id');
        $currentUser = $userModel->find($userId);

        // Keep session avatar in sync
        if (!empty($currentUser['avatar'])) {
            session()->set('avatar', $currentUser['avatar']);
        }

        $data = [
            'title'           => 'Admin Dashboard',
            'current_user'    => $currentUser,
            'total_contacts'  => $userModel->countAll(),
            'total_messages'  => $messageModel->countAll(),
            'total_depts'     => $deptModel->countAll(),
            'recent_logs'     => $auditModel->getWithUser(10),
            'recent_contacts' => $userModel->where('id !=', $userId)->orderBy('created_at', 'DESC')->findAll(5),
        ];

        return view('admin/dashboard', $data);
    }
}
