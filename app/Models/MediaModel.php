<?php

namespace App\Models;

use CodeIgniter\Model;

class MediaModel extends Model
{
    protected $table = 'media';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'filename',
        'original_name',
        'mime_type',
        'file_size',
        'file_path',
        'alt_text_en',
        'alt_text_ar',
        'uploaded_by',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;

    /**
     * Get images only
     */
    public function getImages(): array
    {
        return $this->like('mime_type', 'image/', 'after')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get recent uploads
     */
    public function getRecent(int $limit = 20): array
    {
        return $this->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get media by type
     */
    public function getByType(string $type): array
    {
        return $this->like('mime_type', $type, 'after')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Format file size
     */
    public function formatSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
