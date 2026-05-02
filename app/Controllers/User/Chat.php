<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\ChatModel;
use App\Models\UserModel;

class Chat extends BaseController
{
    protected ChatModel $chatModel;
    protected UserModel $userModel;

    public function __construct()
    {
        $this->chatModel = new ChatModel();
        $this->userModel = new UserModel();
    }

    // ----------------------------------------------------------------
    // GET /user/chat  – conversation list
    // ----------------------------------------------------------------
    public function index(): string
    {
        $userId = session()->get('user_id');

        return view('user/chat/index', [
            'title'         => 'Chat',
            'conversations' => $this->chatModel->getConversationList($userId),
            'users'         => $this->userModel->getActiveUsersExcept($userId),
        ]);
    }

    // ----------------------------------------------------------------
    // GET /user/chat/:id  – open conversation with user :id
    // ----------------------------------------------------------------
    public function room(int $withUserId): string
    {
        $userId  = session()->get('user_id');
        $partner = $this->userModel->find($withUserId);

        if (! $partner) {
            return redirect()->to('/user/chat')->with('error', 'User not found.');
        }

        $this->chatModel->markRead($withUserId, $userId);

        return view('user/chat/room', [
            'title'    => 'Chat with ' . $partner['name'],
            'partner'  => $partner,
            'messages' => $this->chatModel->getConversation($userId, $withUserId),
            'users'    => $this->userModel->getActiveUsersExcept($userId),
            'sendUrl'  => base_url('user/chat/send'),
            'pollUrl'  => base_url('user/chat/poll/' . $withUserId),
            'backUrl'  => base_url('user/chat'),
        ]);
    }

    // ----------------------------------------------------------------
    // POST /user/chat/send  – send a message (AJAX)
    // ----------------------------------------------------------------
    public function send()
    {
        $rules = [
            'receiver_id' => 'required|integer',
            'message'     => 'required|max_length[2000]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)
                                  ->setJSON(['error' => 'Invalid input.']);
        }

        $senderId    = session()->get('user_id');
        $receiverId  = (int) $this->request->getPost('receiver_id');
        $messageText = $this->request->getPost('message');

        $id  = $this->chatModel->insert([
            'sender_id'   => $senderId,
            'receiver_id' => $receiverId,
            'message'     => $messageText,
        ]);

        $row = $this->chatModel->find($id);

        return $this->response->setJSON([
            'success'    => true,
            'id'         => $id,
            'message'    => esc($row['message']),
            'created_at' => date('g:i A', strtotime($row['created_at'])),
            'mine'       => true,
        ]);
    }

    // ----------------------------------------------------------------
    // GET /user/chat/poll/:id  – poll new messages after last_id (AJAX)
    // ----------------------------------------------------------------
    public function poll(int $withUserId)
    {
        $userId = session()->get('user_id');
        $lastId = (int) $this->request->getGet('last_id');

        $rows = $this->chatModel->getNewMessages($userId, $withUserId, $lastId);

        $this->chatModel->markRead($withUserId, $userId);

        $messages = array_map(fn($r) => [
            'id'         => $r['id'],
            'message'    => esc($r['message']),
            'created_at' => date('g:i A', strtotime($r['created_at'])),
            'mine'       => (int) $r['sender_id'] === $userId,
        ], $rows);

        return $this->response->setJSON(['messages' => $messages]);
    }
}
