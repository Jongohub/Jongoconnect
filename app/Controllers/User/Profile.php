<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Profile extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): string
    {
        $user = $this->userModel->find(session()->get('user_id'));

        return view('user/profile', [
            'title' => 'My Profile',
            'user'  => $user,
        ]);
    }

    public function update()
    {
        $userId = session()->get('user_id');

        $rules = [
            'phone'   => 'permit_empty|max_length[20]',
            'address' => 'permit_empty|max_length[500]',
            'avatar'  => 'permit_empty|is_image[avatar]|max_size[avatar,2048]|mime_in[avatar,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
        ];

        // Handle avatar upload
        $file = $this->request->getFile('avatar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/avatars/';
            if (! is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $newName = $file->getRandomName();
            $file->move($uploadPath, $newName);
            $data['avatar'] = $newName;
        }

        $this->userModel->update($userId, $data);

        // Refresh session
        if (isset($data['avatar'])) {
            session()->set('avatar', $data['avatar']);
        }

        return redirect()->to('/user/profile')
                         ->with('success', 'Profile updated successfully.');
    }
}
