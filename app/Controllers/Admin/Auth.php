<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

/**
 * Admin Authentication Controller
 */
class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Login page
     */
    public function login(): string
    {
        // If already logged in, redirect to dashboard
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        return view('admin/auth/login', [
            'error' => session()->getFlashdata('error'),
        ]);
    }

    /**
     * Process login
     */
    public function attemptLogin()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please enter valid credentials.');
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        if (!$user['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Your account has been deactivated.');
        }

        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        // Check if user has admin privileges
        if (!in_array($user['role'], ['admin', 'editor'])) {
            return redirect()->back()->withInput()->with('error', 'You do not have permission to access the admin panel.');
        }

        // Set session
        $session = session();
        $session->set([
            'admin_logged_in' => true,
            'admin_id' => $user['id'],
            'admin_username' => $user['username'],
            'admin_name' => $user['name'],
            'admin_email' => $user['email'],
            'admin_role' => $user['role'],
            'admin_avatar' => $user['avatar'],
        ]);

        // Update last login
        $this->userModel->updateLastLogin($user['id']);

        return redirect()->to('/admin/dashboard')->with('success', 'Welcome back, ' . ($user['name'] ?: $user['username']) . '!');
    }

    /**
     * Logout
     */
    public function logout()
    {
        $session = session();
        $session->remove(['admin_logged_in', 'admin_id', 'admin_username', 'admin_name', 'admin_email', 'admin_role', 'admin_avatar']);

        return redirect()->to('/admin/login')->with('success', 'You have been logged out successfully.');
    }
}
