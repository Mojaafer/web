<?php

namespace App\Controllers\Admin;

use App\Models\PageModel;

/**
 * Admin Pages Controller
 */
class Pages extends BaseAdminController
{
    protected PageModel $pageModel;

    public function __construct()
    {
        $this->pageModel = new PageModel();
    }

    /**
     * List all pages
     */
    public function index(): string
    {
        $pages = $this->pageModel->orderBy('created_at', 'DESC')->findAll();

        return $this->adminView('pages/index', [
            'pageTitle' => 'Pages',
            'pages' => $pages,
        ]);
    }

    /**
     * Create page form
     */
    public function create(): string
    {
        return $this->adminView('pages/form', [
            'pageTitle' => 'Create Page',
            'page' => null,
            'action' => 'create',
        ]);
    }

    /**
     * Store new page
     */
    public function store()
    {
        $rules = [
            'slug' => 'required|max_length[255]|is_unique[pages.slug]|alpha_dash',
            'title_en' => 'required|max_length[255]',
            'title_ar' => 'required|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'slug' => $this->request->getPost('slug'),
            'title_en' => $this->request->getPost('title_en'),
            'title_ar' => $this->request->getPost('title_ar'),
            'content_en' => $this->request->getPost('content_en'),
            'content_ar' => $this->request->getPost('content_ar'),
            'meta_title_en' => $this->request->getPost('meta_title_en'),
            'meta_title_ar' => $this->request->getPost('meta_title_ar'),
            'meta_description_en' => $this->request->getPost('meta_description_en'),
            'meta_description_ar' => $this->request->getPost('meta_description_ar'),
            'status' => $this->request->getPost('status') ?: 'active',
        ];

        if ($this->pageModel->insert($data)) {
            return redirect()->to('/admin/pages')->with('success', 'Page created successfully.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to create page.');
    }

    /**
     * Edit page form
     */
    public function edit(int $id): string
    {
        $page = $this->pageModel->find($id);

        if (!$page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->adminView('pages/form', [
            'pageTitle' => 'Edit Page',
            'page' => $page,
            'action' => 'edit',
        ]);
    }

    /**
     * Update page
     */
    public function update(int $id)
    {
        $page = $this->pageModel->find($id);

        if (!$page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'slug' => "required|max_length[255]|is_unique[pages.slug,id,{$id}]|alpha_dash",
            'title_en' => 'required|max_length[255]',
            'title_ar' => 'required|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'slug' => $this->request->getPost('slug'),
            'title_en' => $this->request->getPost('title_en'),
            'title_ar' => $this->request->getPost('title_ar'),
            'content_en' => $this->request->getPost('content_en'),
            'content_ar' => $this->request->getPost('content_ar'),
            'meta_title_en' => $this->request->getPost('meta_title_en'),
            'meta_title_ar' => $this->request->getPost('meta_title_ar'),
            'meta_description_en' => $this->request->getPost('meta_description_en'),
            'meta_description_ar' => $this->request->getPost('meta_description_ar'),
            'status' => $this->request->getPost('status') ?: 'active',
        ];

        if ($this->pageModel->update($id, $data)) {
            return redirect()->to('/admin/pages')->with('success', 'Page updated successfully.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update page.');
    }

    /**
     * Delete page
     */
    public function delete(int $id)
    {
        $page = $this->pageModel->find($id);

        if (!$page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->pageModel->delete($id)) {
            return redirect()->to('/admin/pages')->with('success', 'Page deleted successfully.');
        }

        return redirect()->back()->with('error', 'Failed to delete page.');
    }
}
