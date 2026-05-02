<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AuditLogModel;

/**
 * Auth – handles login and logout.
 */
class Auth extends BaseController
{
    protected UserModel     $userModel;
    protected AuditLogModel $auditModel;

    public function __construct()
    {
        $this->userModel  = new UserModel();
        $this->auditModel = new AuditLogModel();
    }

    // ----------------------------------------------------------------
    // GET /login
    // ----------------------------------------------------------------
    public function index()
    {
        // Already logged in → redirect to correct dashboard
        if (session()->get('logged_in')) {
            return $this->redirectToDashboard();
        }

        return view('auth/login');
    }

    // ----------------------------------------------------------------
    // POST /login
    // ----------------------------------------------------------------
    public function login()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->findByEmail($email);

        // Verify user exists, is active, and password matches
        if (! $user || ! $user['is_active'] || ! password_verify($password, $user['password'])) {
            $this->auditModel->log(
                $user['id'] ?? null,
                'LOGIN_FAIL',
                'auth',
                null,
                "Failed login attempt for email: {$email}"
            );

            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Invalid email or password.');
        }

        // Set session
        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
            'avatar'    => $user['avatar'] ?? null,
        ]);

        // Audit log
        $this->auditModel->log(
            $user['id'],
            'LOGIN',
            'auth',
            null,
            "{$user['name']} logged in."
        );

        return $this->redirectToDashboard();
    }

    // ----------------------------------------------------------------
    // GET /logout
    // ----------------------------------------------------------------
    public function logout()
    {
        $userId = session()->get('user_id');
        $name   = session()->get('name');

        $this->auditModel->log(
            $userId,
            'LOGOUT',
            'auth',
            null,
            "{$name} logged out."
        );

        session()->destroy();

        return redirect()->to('/login')->with('success', 'You have been logged out.');
    }

    // ----------------------------------------------------------------
    // Helper
    // ----------------------------------------------------------------
    private function redirectToDashboard()
    {
        return session()->get('role') === 'admin'
            ? redirect()->to('/admin/dashboard')
            : redirect()->to('/user/dashboard');
    }
}
