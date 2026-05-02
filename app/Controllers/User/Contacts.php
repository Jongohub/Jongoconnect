<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Contacts extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): string
    {
        $search = $this->request->getGet('search');
        $dept   = $this->request->getGet('dept');
        $userId = session()->get('user_id');

        // Distinct departments for filter dropdown
        $departments = $this->userModel
            ->select('department')
            ->where('department IS NOT NULL')
            ->where('department !=', '')
            ->where('is_active', 1)
            ->distinct()
            ->orderBy('department', 'ASC')
            ->findAll();

        // Build contacts query on a fresh instance
        $model = new UserModel();
        $model->where('is_active', 1)->where('id !=', $userId);

        if ($search) {
            $model->groupStart()
                      ->like('name',    $search)
                      ->orLike('email', $search)
                      ->orLike('phone', $search)
                  ->groupEnd();
        }

        if ($dept) {
            $model->where('department', $dept);
        }

        return view('user/contacts/index', [
            'title'       => 'Contacts',
            'contacts'    => $model->orderBy('name', 'ASC')->findAll(),
            'departments' => $departments,
            'search'      => $search,
            'dept'        => $dept,
        ]);
    }

    public function view(int $id): string
    {
        $contact = $this->userModel->find($id);

        if (! $contact) {
            return redirect()->to('/user/contacts')->with('error', 'Contact not found.');
        }

        return view('user/contacts/view', [
            'title'   => 'Contact Details',
            'contact' => $contact,
        ]);
    }
}
