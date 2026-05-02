<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\MessageModel;
use App\Models\NotificationModel;
use App\Models\UserModel;
use App\Models\DepartmentModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $userId            = session()->get('user_id');
        $messageModel      = new MessageModel();
        $notificationModel = new NotificationModel();
        $userModel         = new UserModel();
        $deptModel         = new DepartmentModel();
        $currentUser       = $userModel->find($userId);

        // Keep session avatar in sync
        if (!empty($currentUser['avatar'])) {
            session()->set('avatar', $currentUser['avatar']);
        }

        $data = [
            'title'           => 'Dashboard',
            'current_user'    => $currentUser,
            'total_contacts'  => $userModel->countAll(),
            'unread_messages' => $messageModel->countUnread($userId),
            'unread_notifs'   => $notificationModel->countUnread($userId),
            'total_depts'     => $deptModel->countAll(),
            'recent_contacts' => $userModel->where('id !=', $userId)->orderBy('created_at', 'DESC')->findAll(5),
            'recent_messages' => $messageModel->getForUser($userId),
        ];

        return view('user/dashboard', $data);
    }
}
