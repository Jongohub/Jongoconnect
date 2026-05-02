<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MessageModel;
use App\Models\UserModel;
use App\Models\AuditLogModel;

class Messages extends BaseController
{
    protected MessageModel  $messageModel;
    protected UserModel     $userModel;
    protected AuditLogModel $auditModel;

    public function __construct()
    {
        $this->messageModel = new MessageModel();
        $this->userModel    = new UserModel();
        $this->auditModel   = new AuditLogModel();
    }

    // ----------------------------------------------------------------
    // GET /admin/messages
    // ----------------------------------------------------------------
    public function index(): string
    {
        return view('admin/messages/index', [
            'title'    => 'Messages',
            'messages' => $this->messageModel->getSent(),
        ]);
    }

    // ----------------------------------------------------------------
    // GET /admin/messages/compose
    // ----------------------------------------------------------------
    public function compose(): string
    {
        return view('admin/messages/compose', [
            'title' => 'Compose Message',
            'users' => $this->userModel->where('role', 'user')
                                       ->where('is_active', 1)
                                       ->findAll(),
        ]);
    }

    // ----------------------------------------------------------------
    // POST /admin/messages/send
    // ----------------------------------------------------------------
    public function send()
    {
        $rules = [
            'subject'      => 'required|max_length[255]',
            'body'         => 'required',
            'receiver_id'  => 'permit_empty|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $receiverId  = $this->request->getPost('receiver_id');
        $isBroadcast = empty($receiverId) ? 1 : 0;

        $id = $this->messageModel->insert([
            'sender_id'    => session()->get('user_id'),
            'receiver_id'  => $isBroadcast ? null : (int) $receiverId,
            'subject'      => $this->request->getPost('subject'),
            'body'         => $this->request->getPost('body'),
            'is_broadcast' => $isBroadcast,
        ]);

        $this->auditModel->log(
            session()->get('user_id'),
            'CREATE',
            'messages',
            $id,
            $isBroadcast
                ? 'Broadcast message sent to all users.'
                : "Message sent to user ID {$receiverId}."
        );

        return redirect()->to('/admin/messages')
                         ->with('success', 'Message sent successfully.');
    }
}
