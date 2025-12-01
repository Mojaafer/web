<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * Base Admin Controller
 */
class BaseAdminController extends BaseController
{
    protected array $adminData = [];

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Get logged in admin data
        $session = session();
        $this->adminData = [
            'id' => $session->get('admin_id'),
            'username' => $session->get('admin_username'),
            'name' => $session->get('admin_name'),
            'email' => $session->get('admin_email'),
            'role' => $session->get('admin_role'),
            'avatar' => $session->get('admin_avatar'),
        ];
    }

    /**
     * Render admin view
     */
    protected function adminView(string $view, array $data = []): string
    {
        $data['admin'] = $this->adminData;
        $data['currentUrl'] = current_url();

        // Get counts for sidebar
        $contactModel = new \App\Models\ContactModel();
        $data['unreadMessages'] = $contactModel->getUnreadCount();

        return view('admin/layouts/main', [
            'content' => view('admin/' . $view, $data),
            'admin' => $this->adminData,
            'unreadMessages' => $data['unreadMessages'],
            'pageTitle' => $data['pageTitle'] ?? 'Dashboard',
        ]);
    }

    /**
     * Check if user has permission
     */
    protected function hasPermission(string $permission): bool
    {
        $role = $this->adminData['role'];

        $permissions = [
            'admin' => ['all'],
            'editor' => ['pages', 'media', 'contacts'],
            'user' => ['profile'],
        ];

        if (isset($permissions[$role])) {
            return in_array('all', $permissions[$role]) || in_array($permission, $permissions[$role]);
        }

        return false;
    }
}
