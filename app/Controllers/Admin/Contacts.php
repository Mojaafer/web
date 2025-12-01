<?php

namespace App\Controllers\Admin;

use App\Models\ContactModel;

/**
 * Admin Contacts Controller
 */
class Contacts extends BaseAdminController
{
    protected ContactModel $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    /**
     * List all contacts
     */
    public function index(): string
    {
        $contacts = $this->contactModel->orderBy('created_at', 'DESC')->findAll();

        return $this->adminView('contacts/index', [
            'pageTitle' => 'Contact Messages',
            'contacts' => $contacts,
        ]);
    }

    /**
     * View single contact
     */
    public function view(int $id): string
    {
        $contact = $this->contactModel->find($id);

        if (!$contact) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Mark as read
        if (!$contact['is_read']) {
            $this->contactModel->markAsRead($id);
        }

        return $this->adminView('contacts/view', [
            'pageTitle' => 'View Message',
            'contact' => $contact,
        ]);
    }

    /**
     * Mark as read
     */
    public function markRead(int $id)
    {
        $contact = $this->contactModel->find($id);

        if (!$contact) {
            return redirect()->to('/admin/contacts')->with('error', 'Message not found.');
        }

        $this->contactModel->markAsRead($id);

        return redirect()->to('/admin/contacts')->with('success', 'Message marked as read.');
    }

    /**
     * Delete contact
     */
    public function delete(int $id)
    {
        $contact = $this->contactModel->find($id);

        if (!$contact) {
            return redirect()->to('/admin/contacts')->with('error', 'Message not found.');
        }

        if ($this->contactModel->delete($id)) {
            return redirect()->to('/admin/contacts')->with('success', 'Message deleted successfully.');
        }

        return redirect()->back()->with('error', 'Failed to delete message.');
    }
}
