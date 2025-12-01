<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // Seed Admin User
        $this->seedAdminUser();

        // Seed Settings
        $this->seedSettings();

        // Seed Sample Pages
        $this->seedPages();
    }

    protected function seedAdminUser()
    {
        $user = [
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'super_admin',
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->table('users')->insert($user);
    }

    protected function seedSettings()
    {
        $settings = [
            [
                'setting_key' => 'site_name',
                'value_en' => 'Bilingual Website',
                'value_ar' => 'موقع ثنائي اللغة',
            ],
            [
                'setting_key' => 'site_description',
                'value_en' => 'A modern bilingual website supporting Arabic and English',
                'value_ar' => 'موقع حديث ثنائي اللغة يدعم العربية والإنجليزية',
            ],
            [
                'setting_key' => 'contact_email',
                'value_en' => 'info@example.com',
                'value_ar' => 'info@example.com',
            ],
            [
                'setting_key' => 'contact_phone',
                'value_en' => '+1 234 567 890',
                'value_ar' => '+1 234 567 890',
            ],
            [
                'setting_key' => 'address',
                'value_en' => '123 Business Street, City, Country',
                'value_ar' => 'شارع الأعمال 123، المدينة، البلد',
            ],
            [
                'setting_key' => 'social_facebook',
                'value_en' => 'https://facebook.com/example',
                'value_ar' => 'https://facebook.com/example',
            ],
            [
                'setting_key' => 'social_twitter',
                'value_en' => 'https://twitter.com/example',
                'value_ar' => 'https://twitter.com/example',
            ],
            [
                'setting_key' => 'social_instagram',
                'value_en' => 'https://instagram.com/example',
                'value_ar' => 'https://instagram.com/example',
            ],
            [
                'setting_key' => 'social_linkedin',
                'value_en' => 'https://linkedin.com/company/example',
                'value_ar' => 'https://linkedin.com/company/example',
            ],
        ];

        foreach ($settings as $setting) {
            $setting['created_at'] = date('Y-m-d H:i:s');
            $setting['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('settings')->insert($setting);
        }
    }

    protected function seedPages()
    {
        $pages = [
            [
                'slug' => 'privacy-policy',
                'title_en' => 'Privacy Policy',
                'title_ar' => 'سياسة الخصوصية',
                'content_en' => '<h2>Privacy Policy</h2><p>This is a sample privacy policy page. Please update with your actual privacy policy content.</p>',
                'content_ar' => '<h2>سياسة الخصوصية</h2><p>هذه صفحة نموذجية لسياسة الخصوصية. يرجى التحديث بمحتوى سياسة الخصوصية الفعلي.</p>',
                'meta_title_en' => 'Privacy Policy - Bilingual Website',
                'meta_title_ar' => 'سياسة الخصوصية - موقع ثنائي اللغة',
                'meta_description_en' => 'Our privacy policy explains how we handle your data.',
                'meta_description_ar' => 'توضح سياسة الخصوصية كيفية تعاملنا مع بياناتك.',
                'status' => 'active',
            ],
            [
                'slug' => 'terms-of-service',
                'title_en' => 'Terms of Service',
                'title_ar' => 'شروط الخدمة',
                'content_en' => '<h2>Terms of Service</h2><p>This is a sample terms of service page. Please update with your actual terms.</p>',
                'content_ar' => '<h2>شروط الخدمة</h2><p>هذه صفحة نموذجية لشروط الخدمة. يرجى التحديث بالشروط الفعلية.</p>',
                'meta_title_en' => 'Terms of Service - Bilingual Website',
                'meta_title_ar' => 'شروط الخدمة - موقع ثنائي اللغة',
                'meta_description_en' => 'Our terms of service govern your use of our website.',
                'meta_description_ar' => 'تحكم شروط الخدمة استخدامك لموقعنا.',
                'status' => 'active',
            ],
        ];

        foreach ($pages as $page) {
            $page['created_at'] = date('Y-m-d H:i:s');
            $page['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('pages')->insert($page);
        }
    }
}
