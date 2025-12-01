<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
    protected $table = 'contact_messages';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'language',
        'ip_address',
        'is_read',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[255]',
        'email' => 'required|valid_email|max_length[255]',
        'message' => 'required|min_length[10]',
    ];

    protected $validationMessages = [];

    /**
     * Get unread messages count
     */
    public function getUnreadCount(): int
    {
        return $this->where('is_read', false)->countAllResults();
    }

    /**
     * Mark message as read
     */
    public function markAsRead(int $id): bool
    {
        return $this->update($id, ['is_read' => true]);
    }

    /**
     * Get recent messages
     */
    public function getRecent(int $limit = 10): array
    {
        return $this->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get messages by language
     */
    public function getByLanguage(string $language): array
    {
        return $this->where('language', $language)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }
}
