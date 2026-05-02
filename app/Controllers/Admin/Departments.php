<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DepartmentModel;
use App\Models\AuditLogModel;

class Departments extends BaseController
{
    protected DepartmentModel $deptModel;
    protected AuditLogModel   $auditModel;

    public function __construct()
    {
        $this->deptModel  = new DepartmentModel();
        $this->auditModel = new AuditLogModel();
    }

    public function index(): string
    {
        return view('admin/departments/index', [
            'title'       => 'Departments',
            'departments' => $this->deptModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $name = trim($this->request->getPost('name'));

        if (empty($name)) {
            return redirect()->back()->with('error', 'Department name is required.');
        }

        // Check duplicate
        if ($this->deptModel->where('name', $name)->first()) {
            return redirect()->back()->with('error', "Department '{$name}' already exists.");
        }

        $id = $this->deptModel->insert(['name' => $name]);

        $this->auditModel->log(
            session()->get('user_id'), 'CREATE', 'departments', $id,
            "Created department: {$name}"
        );

        return redirect()->to('/admin/departments')->with('success', "Department '{$name}' added.");
    }

    public function delete(int $id)
    {
        $dept = $this->deptModel->find($id);
        if (! $dept) {
            return redirect()->to('/admin/departments')->with('error', 'Department not found.');
        }

        $this->deptModel->delete($id);

        $this->auditModel->log(
            session()->get('user_id'), 'DELETE', 'departments', $id,
            "Deleted department: {$dept['name']}"
        );

        return redirect()->to('/admin/departments')->with('success', "Department '{$dept['name']}' deleted.");
    }
}
