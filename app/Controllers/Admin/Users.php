<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\AuditLogModel;
use App\Models\DepartmentModel;

class Users extends BaseController
{
    protected UserModel      $userModel;
    protected AuditLogModel  $auditModel;
    protected DepartmentModel $deptModel;

    public function __construct()
    {
        $this->userModel  = new UserModel();
        $this->auditModel = new AuditLogModel();
        $this->deptModel  = new DepartmentModel();
    }

    // ----------------------------------------------------------------
    // GET /admin/users
    // ----------------------------------------------------------------
    public function index(): string
    {
        $search = $this->request->getGet('search');
        $role   = $this->request->getGet('role');
        $dept   = $this->request->getGet('dept');
        $status = $this->request->getGet('status');

        $builder = $this->userModel->orderBy('created_at', 'DESC');

        if ($search) {
            $builder->groupStart()
                        ->like('name', $search)
                        ->orLike('email', $search)
                        ->orLike('department', $search)
                    ->groupEnd();
        }
        if ($role !== null && $role !== '') {
            $builder->where('role', $role);
        }
        if ($dept !== null && $dept !== '') {
            $builder->where('department', $dept);
        }
        if ($status !== null && $status !== '') {
            $builder->where('is_active', (int) $status);
        }

        // Distinct departments for filter dropdown
        $departments = $this->userModel->select('department')
                            ->where('department IS NOT NULL')
                            ->where('department !=', '')
                            ->distinct()
                            ->orderBy('department', 'ASC')
                            ->findAll();

        return view('admin/users/index', [
            'title'       => 'Contacts',
            'users'       => $builder->findAll(),
            'search'      => $search,
            'role'        => $role,
            'dept'        => $dept,
            'status'      => $status,
            'departments' => $departments,
        ]);
    }

    // ----------------------------------------------------------------
    // GET /admin/users/create
    // ----------------------------------------------------------------
    public function create(): string
    {
        return view('admin/users/form', [
            'title'       => 'Add Contact',
            'user'        => null,
            'departments' => $this->deptModel->getAllNames(),
        ]);
    }

    // ----------------------------------------------------------------
    // POST /admin/users/store
    // ----------------------------------------------------------------
    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[2]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,user]',
            'phone'    => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $id = $this->userModel->insert([
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'password'   => $this->request->getPost('password'), // hashed by model hook
            'role'       => $this->request->getPost('role'),
            'phone'      => $this->request->getPost('phone'),
            'department' => $this->request->getPost('department'),
            'is_active'  => $this->request->getPost('is_active') ?? 1,
        ]);

        $this->auditModel->log(
            session()->get('user_id'),
            'CREATE',
            'users',
            $id,
            "Created user: " . $this->request->getPost('name')
        );

        return redirect()->to('/admin/contacts')
                         ->with('success', 'Contact created successfully.');
    }

    // ----------------------------------------------------------------
    // GET /admin/users/edit/:id
    // ----------------------------------------------------------------
    public function edit(int $id): string
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            return redirect()->to('/admin/contacts')->with('error', 'Contact not found.');
        }

        return view('admin/users/form', [
            'title'       => 'Edit Contact',
            'user'        => $user,
            'departments' => $this->deptModel->getAllNames(),
        ]);
    }

    // ----------------------------------------------------------------
    // POST /admin/users/update/:id
    // ----------------------------------------------------------------
    public function update(int $id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            return redirect()->to('/admin/contacts')->with('error', 'Contact not found.');
        }

        $emailRule = 'required|valid_email';
        if ($this->request->getPost('email') !== $user['email']) {
            $emailRule .= '|is_unique[users.email]';
        }

        $rules = [
            'name'     => 'required|min_length[2]|max_length[100]',
            'email'    => $emailRule,
            'password' => 'permit_empty|min_length[6]',
            'role'     => 'required|in_list[admin,user]',
            'phone'    => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'role'       => $this->request->getPost('role'),
            'phone'      => $this->request->getPost('phone'),
            'department' => $this->request->getPost('department'),
            'is_active'  => $this->request->getPost('is_active') ?? 1,
        ];

        // Only update password if provided
        $password = $this->request->getPost('password');
        if (! empty($password)) {
            $data['password'] = $password; // model hook will hash it
        }

        $this->userModel->update($id, $data);

        $this->auditModel->log(
            session()->get('user_id'),
            'UPDATE',
            'users',
            $id,
            "Updated user: {$data['name']}"
        );

        return redirect()->to('/admin/contacts')
                         ->with('success', 'Contact updated successfully.');
    }

    // ----------------------------------------------------------------
    // POST /admin/users/delete/:id
    // ----------------------------------------------------------------
    public function delete(int $id)
    {
        // Prevent self-deletion
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/contacts')
                             ->with('error', 'You cannot delete your own account.');
        }

        $user = $this->userModel->find($id);

        if (! $user) {
            return redirect()->to('/admin/contacts')->with('error', 'Contact not found.');
        }

        $this->userModel->delete($id);

        $this->auditModel->log(
            session()->get('user_id'),
            'DELETE',
            'users',
            $id,
            "Deleted user: {$user['name']}"
        );

        return redirect()->to('/admin/contacts')
                         ->with('success', 'Contact deleted successfully.');
    }
}
