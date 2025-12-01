<?php

namespace App\Controllers\Admin;

use App\Models\SettingModel;

/**
 * Admin Settings Controller
 */
class Settings extends BaseAdminController
{
    protected SettingModel $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    /**
     * Settings page
     */
    public function index(): string
    {
        $settings = $this->settingModel->findAll();

        // Convert to key-value array
        $settingsArray = [];
        foreach ($settings as $setting) {
            $settingsArray[$setting['setting_key']] = $setting;
        }

        return $this->adminView('settings/index', [
            'pageTitle' => 'Settings',
            'settings' => $settingsArray,
        ]);
    }

    /**
     * Update settings
     */
    public function update()
    {
        $settings = $this->request->getPost('settings');

        if (is_array($settings)) {
            foreach ($settings as $key => $values) {
                $existing = $this->settingModel->where('setting_key', $key)->first();

                $data = [
                    'setting_key' => $key,
                    'value_en' => $values['en'] ?? '',
                    'value_ar' => $values['ar'] ?? '',
                ];

                if ($existing) {
                    $this->settingModel->update($existing['id'], $data);
                } else {
                    $this->settingModel->insert($data);
                }
            }
        }

        return redirect()->to('/admin/settings')->with('success', 'Settings updated successfully.');
    }
}
