<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

/**
 * Admin Profile Controller
 */
class Profile extends BaseAdminController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Profile page
     */
    public function index(): string
    {
        $user = $this->userModel->find($this->adminData['id']);

        return $this->adminView('profile/index', [
            'pageTitle' => 'My Profile',
            'user' => $user,
        ]);
    }

    /**
     * Update profile
     */
    public function update()
    {
        $id = $this->adminData['id'];

        $rules = [
            'name' => 'max_length[255]',
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
        ];

        if ($this->userModel->update($id, $data)) {
            // Update session
            session()->set([
                'admin_name' => $data['name'],
                'admin_email' => $data['email'],
            ]);

            return redirect()->to('/admin/profile')->with('success', 'Profile updated successfully.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update profile.');
    }

    /**
     * Change password
     */
    public function changePassword()
    {
        $id = $this->adminData['id'];
        $user = $this->userModel->find($id);

        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        // Verify current password
        if (!$this->userModel->verifyPassword($this->request->getPost('current_password'), $user['password'])) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        // Update password
        if ($this->userModel->update($id, ['password' => $this->request->getPost('new_password')])) {
            return redirect()->to('/admin/profile')->with('success', 'Password changed successfully.');
        }

        return redirect()->back()->with('error', 'Failed to change password.');
    }
}
