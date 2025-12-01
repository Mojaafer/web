<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

/**
 * Admin Users Controller
 */
class Users extends BaseAdminController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * List all users
     */
    public function index(): string
    {
        // Only admins can manage users
        if ($this->adminData['role'] !== 'admin') {
            return redirect()->to('/admin/dashboard')->with('error', 'You do not have permission to manage users.');
        }

        $users = $this->userModel->orderBy('created_at', 'DESC')->findAll();

        return $this->adminView('users/index', [
            'pageTitle' => 'Users',
            'users' => $users,
        ]);
    }

    /**
     * Create user form
     */
    public function create(): string
    {
        if ($this->adminData['role'] !== 'admin') {
            return redirect()->to('/admin/dashboard')->with('error', 'You do not have permission to create users.');
        }

        return $this->adminView('users/form', [
            'pageTitle' => 'Create User',
            'user' => null,
            'action' => 'create',
        ]);
    }

    /**
     * Store new user
     */
    public function store()
    {
        if ($this->adminData['role'] !== 'admin') {
            return redirect()->to('/admin/dashboard')->with('error', 'Permission denied.');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[100]|is_unique[users.username]|alpha_dash',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
            'role' => 'required|in_list[admin,editor,user]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'name' => $this->request->getPost('name'),
            'role' => $this->request->getPost('role'),
            'is_active' => $this->request->getPost('is_active') ? true : false,
        ];

        if ($this->userModel->insert($data)) {
            return redirect()->to('/admin/users')->with('success', 'User created successfully.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to create user.');
    }

    /**
     * Edit user form
     */
    public function edit(int $id): string
    {
        if ($this->adminData['role'] !== 'admin') {
            return redirect()->to('/admin/dashboard')->with('error', 'Permission denied.');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->adminView('users/form', [
            'pageTitle' => 'Edit User',
            'user' => $user,
            'action' => 'edit',
        ]);
    }

    /**
     * Update user
     */
    public function update(int $id)
    {
        if ($this->adminData['role'] !== 'admin') {
            return redirect()->to('/admin/dashboard')->with('error', 'Permission denied.');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'username' => "required|min_length[3]|max_length[100]|is_unique[users.username,id,{$id}]|alpha_dash",
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role' => 'required|in_list[admin,editor,user]',
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[8]';
            $rules['password_confirm'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'name' => $this->request->getPost('name'),
            'role' => $this->request->getPost('role'),
            'is_active' => $this->request->getPost('is_active') ? true : false,
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        if ($this->userModel->update($id, $data)) {
            return redirect()->to('/admin/users')->with('success', 'User updated successfully.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update user.');
    }

    /**
     * Delete user
     */
    public function delete(int $id)
    {
        if ($this->adminData['role'] !== 'admin') {
            return redirect()->to('/admin/dashboard')->with('error', 'Permission denied.');
        }

        // Cannot delete yourself
        if ($id == $this->adminData['id']) {
            return redirect()->to('/admin/users')->with('error', 'You cannot delete your own account.');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'User not found.');
        }

        if ($this->userModel->delete($id)) {
            return redirect()->to('/admin/users')->with('success', 'User deleted successfully.');
        }

        return redirect()->back()->with('error', 'Failed to delete user.');
    }
}
