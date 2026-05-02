<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\NotificationModel;
use App\Models\UserModel;
use App\Models\AuditLogModel;

class Notifications extends BaseController
{
    protected NotificationModel $notifModel;
    protected UserModel         $userModel;
    protected AuditLogModel     $auditModel;

    public function __construct()
    {
        $this->notifModel = new NotificationModel();
        $this->userModel  = new UserModel();
        $this->auditModel = new AuditLogModel();
    }

    // ----------------------------------------------------------------
    // GET /admin/notifications
    // ----------------------------------------------------------------
    public function index(): string
    {
        return view('admin/notifications/index', [
            'title'         => 'Notifications',
            'notifications' => $this->notifModel->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    // ----------------------------------------------------------------
    // GET /admin/notifications/create
    // ----------------------------------------------------------------
    public function create(): string
    {
        return view('admin/notifications/create', [
            'title' => 'Send Notification',
            'users' => $this->userModel->where('role', 'user')
                                       ->where('is_active', 1)
                                       ->findAll(),
        ]);
    }

    // ----------------------------------------------------------------
    // POST /admin/notifications/send
    // ----------------------------------------------------------------
    public function send()
    {
        $rules = [
            'title'       => 'required|max_length[255]',
            'message'     => 'required',
            'type'        => 'required|in_list[info,success,warning,danger]',
            'receiver_id' => 'permit_empty|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $receiverId  = $this->request->getPost('receiver_id');
        $isBroadcast = empty($receiverId);

        $id = $this->notifModel->insert([
            'user_id' => $isBroadcast ? null : (int) $receiverId,
            'title'   => $this->request->getPost('title'),
            'message' => $this->request->getPost('message'),
            'type'    => $this->request->getPost('type'),
            'is_read' => 0,
        ]);

        $this->auditModel->log(
            session()->get('user_id'),
            'CREATE',
            'notifications',
            $id,
            $isBroadcast
                ? 'Broadcast notification sent to all users.'
                : "Notification sent to user ID {$receiverId}."
        );

        return redirect()->to('/admin/notifications')
                         ->with('success', 'Notification sent successfully.');
    }

    // GET /admin/notifications/poll (AJAX)
    public function poll()
    {
        $count = $this->notifModel->countUnread(session()->get('user_id'));
        return $this->response->setJSON(['count' => $count]);
    }
}
