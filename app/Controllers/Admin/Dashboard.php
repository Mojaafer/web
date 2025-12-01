<?php

namespace App\Controllers\Admin;

use App\Models\PageModel;
use App\Models\ContactModel;
use App\Models\SettingModel;
use App\Models\MediaModel;
use App\Models\UserModel;

/**
 * Admin Dashboard Controller
 */
class Dashboard extends BaseAdminController
{
    /**
     * Dashboard home
     */
    public function index(): string
    {
        $pageModel = new PageModel();
        $contactModel = new ContactModel();
        $mediaModel = new MediaModel();
        $userModel = new UserModel();

        // Get statistics
        $stats = [
            'pages' => $pageModel->countAllResults(),
            'contacts' => $contactModel->countAllResults(),
            'unreadContacts' => $contactModel->getUnreadCount(),
            'media' => $mediaModel->countAllResults(),
            'users' => $userModel->countAllResults(),
        ];

        // Recent contacts
        $recentContacts = $contactModel->getRecent(5);

        // Recent media
        $recentMedia = $mediaModel->getRecent(6);

        return $this->adminView('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'recentContacts' => $recentContacts,
            'recentMedia' => $recentMedia,
        ]);
    }
}
