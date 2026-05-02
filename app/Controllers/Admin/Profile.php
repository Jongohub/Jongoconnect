<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\AuditLogModel;
use App\Models\DepartmentModel;

class Profile extends BaseController
{
    protected UserModel     $userModel;
    protected AuditLogModel $auditModel;

    public function __construct()
    {
        $this->userModel  = new UserModel();
        $this->auditModel = new AuditLogModel();
    }

    public function index(): string
    {
        $user = $this->userModel->find(session()->get('user_id'));

        return view('admin/profile', [
            'title'       => 'My Profile',
            'user'        => $user,
            'departments' => (new DepartmentModel())->getAllNames(),
        ]);
    }

    public function update()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        // Email uniqueness — skip if unchanged
        $emailRule = 'required|valid_email|max_length[150]';
        if ($this->request->getPost('email') !== $user['email']) {
            $emailRule .= '|is_unique[users.email]';
        }

        $rules = [
            'name'       => 'required|min_length[2]|max_length[100]',
            'email'      => $emailRule,
            'phone'      => 'permit_empty|max_length[20]',
            'address'    => 'permit_empty|max_length[500]',
            'department' => 'permit_empty|max_length[100]',
            'password'   => 'permit_empty|min_length[6]',
            'avatar'     => 'permit_empty|is_image[avatar]|max_size[avatar,2048]|mime_in[avatar,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'phone'      => $this->request->getPost('phone'),
            'address'    => $this->request->getPost('address'),
            'department' => $this->request->getPost('department'),
        ];

        // Password — only update if provided
        $password = $this->request->getPost('password');
        if (! empty($password)) {
            $data['password'] = $password;
        }

        // Avatar upload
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
        session()->set('name',  $data['name']);
        session()->set('email', $data['email']);
        if (isset($data['avatar'])) {
            session()->set('avatar', $data['avatar']);
        }

        $this->auditModel->log(
            $userId, 'UPDATE', 'profile', $userId,
            'Admin updated their profile.'
        );

        return redirect()->to('/admin/profile')
                         ->with('success', 'Profile updated successfully.');
    }
}
