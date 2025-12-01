<?php

namespace App\Controllers;

use App\Models\ContactModel;

/**
 * Contact Controller
 *
 * Handles the contact form.
 */
class Contact extends BaseController
{
    protected ContactModel $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    /**
     * Contact page
     */
    public function index(): string
    {
        $this->setMeta(
            lang('App.metaContactTitle'),
            lang('App.contactSubtitle')
        );

        return $this->render('contact/index', [
            'validation' => \Config\Services::validation(),
        ]);
    }

    /**
     * Handle contact form submission
     */
    public function submit()
    {
        // Validation rules
        $rules = [
            'name' => [
                'rules' => 'required|min_length[2]|max_length[255]',
                'errors' => [
                    'required' => lang('Validation.name_required'),
                    'min_length' => lang('Validation.min_length'),
                    'max_length' => lang('Validation.max_length'),
                ],
            ],
            'email' => [
                'rules' => 'required|valid_email|max_length[255]',
                'errors' => [
                    'required' => lang('Validation.email_required'),
                    'valid_email' => lang('Validation.email_invalid'),
                ],
            ],
            'message' => [
                'rules' => 'required|min_length[10]',
                'errors' => [
                    'required' => lang('Validation.message_required'),
                    'min_length' => lang('Validation.message_min_length'),
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Prepare data
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'subject' => $this->request->getPost('subject'),
            'message' => $this->request->getPost('message'),
            'language' => $this->locale,
            'ip_address' => $this->request->getIPAddress(),
        ];

        // Save message
        if ($this->contactModel->insert($data)) {
            // Optionally send email notification here
            // $this->sendNotificationEmail($data);

            return redirect()
                ->back()
                ->with('success', lang('App.messageSent'));
        }

        return redirect()
            ->back()
            ->withInput()
            ->with('error', lang('App.messageFailed'));
    }

    /**
     * Send email notification (placeholder)
     */
    protected function sendNotificationEmail(array $data): void
    {
        // Configure email in app/Config/Email.php
        // $email = \Config\Services::email();
        // $email->setTo('admin@example.com');
        // $email->setSubject('New Contact Form Submission');
        // $email->setMessage("...");
        // $email->send();
    }
}
