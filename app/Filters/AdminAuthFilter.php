<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Admin Authentication Filter
 */
class AdminAuthFilter implements FilterInterface
{
    /**
     * Check if user is logged in as admin
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (!$session->get('admin_logged_in')) {
            return redirect()->to('/admin/login')->with('error', 'Please login to access admin panel.');
        }

        // Check if user is still active
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($session->get('admin_id'));

        if (!$user || !$user['is_active']) {
            $session->destroy();
            return redirect()->to('/admin/login')->with('error', 'Your account has been deactivated.');
        }

        return $request;
    }

    /**
     * After filter
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}
