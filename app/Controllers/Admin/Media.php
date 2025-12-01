<?php

namespace App\Controllers\Admin;

use App\Models\MediaModel;

/**
 * Admin Media Controller
 */
class Media extends BaseAdminController
{
    protected MediaModel $mediaModel;

    public function __construct()
    {
        $this->mediaModel = new MediaModel();
    }

    /**
     * Media library
     */
    public function index(): string
    {
        $media = $this->mediaModel->orderBy('created_at', 'DESC')->findAll();

        return $this->adminView('media/index', [
            'pageTitle' => 'Media Library',
            'media' => $media,
        ]);
    }

    /**
     * Browse media (for WYSIWYG)
     */
    public function browse(): string
    {
        $media = $this->mediaModel->getImages();

        return view('admin/media/browse', [
            'media' => $media,
        ]);
    }

    /**
     * Upload media
     */
    public function upload()
    {
        $file = $this->request->getFile('file');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid file upload.',
            ]);
        }

        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'];
        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File type not allowed.',
            ]);
        }

        // Max file size (5MB)
        if ($file->getSize() > 5 * 1024 * 1024) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File size exceeds 5MB limit.',
            ]);
        }

        // Generate unique filename
        $newName = $file->getRandomName();

        // Move file
        $uploadPath = WRITEPATH . 'uploads/' . date('Y/m/');
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        if ($file->move($uploadPath, $newName)) {
            $data = [
                'filename' => $newName,
                'original_name' => $file->getClientName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'file_path' => 'uploads/' . date('Y/m/') . $newName,
                'uploaded_by' => $this->adminData['id'],
            ];

            $id = $this->mediaModel->insert($data);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'File uploaded successfully.',
                'data' => [
                    'id' => $id,
                    'url' => base_url('writable/' . $data['file_path']),
                    'filename' => $data['original_name'],
                ],
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to upload file.',
        ]);
    }

    /**
     * Delete media
     */
    public function delete(int $id)
    {
        $media = $this->mediaModel->find($id);

        if (!$media) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Media not found.',
            ]);
        }

        // Delete file
        $filePath = WRITEPATH . $media['file_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        if ($this->mediaModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Media deleted successfully.',
                ]);
            }
            return redirect()->to('/admin/media')->with('success', 'Media deleted successfully.');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete media.',
            ]);
        }
        return redirect()->back()->with('error', 'Failed to delete media.');
    }
}
