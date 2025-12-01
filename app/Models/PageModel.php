<?php

namespace App\Models;

use CodeIgniter\Model;

class PageModel extends Model
{
    protected $table = 'pages';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'slug',
        'title_en',
        'title_ar',
        'content_en',
        'content_ar',
        'meta_title_en',
        'meta_title_ar',
        'meta_description_en',
        'meta_description_ar',
        'status',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'slug' => 'required|max_length[255]|is_unique[pages.slug,id,{id}]',
        'title_en' => 'required|max_length[255]',
        'title_ar' => 'required|max_length[255]',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;

    /**
     * Get page by slug
     */
    public function getBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)
            ->where('status', 'active')
            ->first();
    }

    /**
     * Get active pages
     */
    public function getActivePages(): array
    {
        return $this->where('status', 'active')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get localized title
     */
    public function getLocalizedTitle(array $page, string $locale = 'en'): string
    {
        $field = 'title_' . $locale;
        return $page[$field] ?? $page['title_en'] ?? '';
    }

    /**
     * Get localized content
     */
    public function getLocalizedContent(array $page, string $locale = 'en'): string
    {
        $field = 'content_' . $locale;
        return $page[$field] ?? $page['content_en'] ?? '';
    }
}
