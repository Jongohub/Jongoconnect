<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\MessageModel;

class Messages extends BaseController
{
    protected MessageModel $messageModel;

    public function __construct()
    {
        $this->messageModel = new MessageModel();
    }

    // ----------------------------------------------------------------
    // GET /user/messages
    // ----------------------------------------------------------------
    public function index(): string
    {
        $userId   = session()->get('user_id');
        $messages = $this->messageModel->getForUser($userId);

        // Mark all as read on open
        $this->messageModel->set('is_read', 1)
                           ->groupStart()
                               ->where('receiver_id', $userId)
                               ->orWhere('is_broadcast', 1)
                           ->groupEnd()
                           ->where('is_read', 0)
                           ->update();

        return view('user/messages/index', [
            'title'    => 'Updates',
            'messages' => $messages,
        ]);
    }
}
