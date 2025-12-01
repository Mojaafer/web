<?php

namespace App\Controllers;

/**
 * Home Controller
 *
 * Handles the homepage and language redirect.
 */
class Home extends BaseController
{
    /**
     * Redirect root URL to default language
     */
    public function redirect(): \CodeIgniter\HTTP\RedirectResponse
    {
        // Check session for preferred language
        $session = session();
        $locale = $session->get('locale');

        // If no session, try to detect browser language
        if (!$locale) {
            $negotiate = service('negotiator');
            $supported = config('App')->supportedLocales;
            $locale = $negotiate->language($supported);
        }

        // Fallback to default
        if (!$locale || !in_array($locale, config('App')->supportedLocales, true)) {
            $locale = config('App')->defaultLocale;
        }

        return redirect()->to('/' . $locale . '/');
    }

    /**
     * Homepage
     */
    public function index(): string
    {
        $this->setMeta(
            lang('App.metaHomeTitle'),
            lang('App.siteDescription')
        );

        // Features data
        $features = [
            [
                'icon' => 'bi-lightning-charge',
                'title_en' => 'Fast Performance',
                'title_ar' => 'أداء سريع',
                'desc_en' => 'Lightning-fast load times and optimized code.',
                'desc_ar' => 'أوقات تحميل سريعة جداً وكود محسّن.',
            ],
            [
                'icon' => 'bi-shield-check',
                'title_en' => 'Secure',
                'title_ar' => 'آمن',
                'desc_en' => 'Built with security best practices in mind.',
                'desc_ar' => 'مبني مع أفضل ممارسات الأمان.',
            ],
            [
                'icon' => 'bi-phone',
                'title_en' => 'Responsive',
                'title_ar' => 'متجاوب',
                'desc_en' => 'Perfect display on all devices and screen sizes.',
                'desc_ar' => 'عرض مثالي على جميع الأجهزة وأحجام الشاشات.',
            ],
            [
                'icon' => 'bi-translate',
                'title_en' => 'Bilingual',
                'title_ar' => 'ثنائي اللغة',
                'desc_en' => 'Full support for Arabic and English languages.',
                'desc_ar' => 'دعم كامل للغتين العربية والإنجليزية.',
            ],
        ];

        return $this->render('home/index', [
            'features' => $features,
        ]);
    }
}
