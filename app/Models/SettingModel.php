<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'setting_key',
        'value_en',
        'value_ar',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'setting_key' => 'required|max_length[255]|is_unique[settings.setting_key,id,{id}]',
    ];

    /**
     * Get setting value by key
     */
    public function getValue(string $key, string $locale = 'en'): ?string
    {
        $setting = $this->where('setting_key', $key)->first();

        if (!$setting) {
            return null;
        }

        $field = 'value_' . $locale;
        return $setting[$field] ?? $setting['value_en'] ?? null;
    }

    /**
     * Set setting value
     */
    public function setValue(string $key, string $valueEn, string $valueAr = null): bool
    {
        $existing = $this->where('setting_key', $key)->first();

        $data = [
            'setting_key' => $key,
            'value_en' => $valueEn,
            'value_ar' => $valueAr ?? $valueEn,
        ];

        if ($existing) {
            return $this->update($existing['id'], $data);
        }

        return $this->insert($data) !== false;
    }

    /**
     * Get all settings as key-value array
     */
    public function getAllSettings(string $locale = 'en'): array
    {
        $settings = $this->findAll();
        $result = [];

        foreach ($settings as $setting) {
            $field = 'value_' . $locale;
            $result[$setting['setting_key']] = $setting[$field] ?? $setting['value_en'];
        }

        return $result;
    }
}
