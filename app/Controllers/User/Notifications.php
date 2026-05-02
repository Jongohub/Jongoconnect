<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\NotificationModel;

class Notifications extends BaseController
{
    protected NotificationModel $notifModel;

    public function __construct()
    {
        $this->notifModel = new NotificationModel();
    }

    public function index(): string
    {
        $userId = session()->get('user_id');
        return view('user/notifications/index', [
            'title'         => 'Notifications',
            'notifications' => $this->notifModel->getForUser($userId),
        ]);
    }

    public function markRead(int $id)
    {
        $this->notifModel->markRead($id, session()->get('user_id'));
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true]);
        }
        return redirect()->to('/user/notifications');
    }

    public function markAllRead()
    {
        $this->notifModel->markAllRead(session()->get('user_id'));
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true]);
        }
        return redirect()->to('/user/notifications');
    }

    public function delete(int $id)
    {
        $this->notifModel->deleteForUser($id, session()->get('user_id'));
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true]);
        }
        return redirect()->to('/user/notifications');
    }

    public function clearAll()
    {
        $this->notifModel->clearAllForUser(session()->get('user_id'));
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true]);
        }
        return redirect()->to('/user/notifications');
    }

    public function poll()
    {
        $count = $this->notifModel->countUnread(session()->get('user_id'));
        return $this->response->setJSON(['count' => $count]);
    }
}
