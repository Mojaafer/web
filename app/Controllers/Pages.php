<?php

namespace App\Controllers;

use App\Models\PageModel;

/**
 * Pages Controller
 *
 * Handles static and dynamic pages.
 */
class Pages extends BaseController
{
    protected PageModel $pageModel;

    public function __construct()
    {
        $this->pageModel = new PageModel();
    }

    /**
     * About page
     */
    public function about(): string
    {
        $this->setMeta(
            lang('App.metaAboutTitle'),
            lang('App.aboutSubtitle')
        );

        // Team members data
        $team = [
            [
                'name_en' => 'John Smith',
                'name_ar' => 'جون سميث',
                'role_en' => 'CEO & Founder',
                'role_ar' => 'الرئيس التنفيذي والمؤسس',
                'image' => 'team-1.jpg',
            ],
            [
                'name_en' => 'Sarah Johnson',
                'name_ar' => 'سارة جونسون',
                'role_en' => 'CTO',
                'role_ar' => 'المدير التقني',
                'image' => 'team-2.jpg',
            ],
            [
                'name_en' => 'Ahmed Hassan',
                'name_ar' => 'أحمد حسن',
                'role_en' => 'Lead Developer',
                'role_ar' => 'مطور رئيسي',
                'image' => 'team-3.jpg',
            ],
        ];

        return $this->render('pages/about', [
            'team' => $team,
        ]);
    }

    /**
     * Services page
     */
    public function services(): string
    {
        $this->setMeta(
            lang('App.metaServicesTitle'),
            lang('App.servicesSubtitle')
        );

        // Services data
        $services = [
            [
                'icon' => 'bi-code-slash',
                'title_en' => 'Web Development',
                'title_ar' => 'تطوير المواقع',
                'desc_en' => 'Custom web applications built with modern frameworks like CodeIgniter, Laravel, and React. We create scalable, secure, and high-performance solutions.',
                'desc_ar' => 'تطبيقات ويب مخصصة مبنية بأحدث الأطر مثل CodeIgniter و Laravel و React. نقوم بإنشاء حلول قابلة للتطوير وآمنة وعالية الأداء.',
            ],
            [
                'icon' => 'bi-phone',
                'title_en' => 'Mobile Apps',
                'title_ar' => 'تطبيقات الموبايل',
                'desc_en' => 'Native iOS and Android apps, as well as cross-platform solutions using Flutter and React Native. Beautiful, fast, and user-friendly.',
                'desc_ar' => 'تطبيقات iOS و Android أصلية، بالإضافة إلى حلول متعددة المنصات باستخدام Flutter و React Native. جميلة وسريعة وسهلة الاستخدام.',
            ],
            [
                'icon' => 'bi-cloud',
                'title_en' => 'Cloud Solutions',
                'title_ar' => 'حلول السحابة',
                'desc_en' => 'Cloud infrastructure design and management on AWS, Google Cloud, and Azure. Scalable architecture that grows with your business.',
                'desc_ar' => 'تصميم وإدارة البنية التحتية السحابية على AWS و Google Cloud و Azure. بنية قابلة للتطوير تنمو مع عملك.',
            ],
            [
                'icon' => 'bi-lightbulb',
                'title_en' => 'Consulting',
                'title_ar' => 'الاستشارات',
                'desc_en' => 'Expert guidance for your digital transformation journey. We help you make the right technology decisions for your business.',
                'desc_ar' => 'إرشادات خبيرة لرحلة التحول الرقمي الخاصة بك. نساعدك على اتخاذ قرارات التكنولوجيا الصحيحة لعملك.',
            ],
            [
                'icon' => 'bi-palette',
                'title_en' => 'UI/UX Design',
                'title_ar' => 'تصميم واجهة المستخدم',
                'desc_en' => 'Beautiful, intuitive designs that delight users. We focus on user experience to create interfaces that are both functional and visually appealing.',
                'desc_ar' => 'تصاميم جميلة وبديهية تسعد المستخدمين. نركز على تجربة المستخدم لإنشاء واجهات عملية وجذابة بصرياً.',
            ],
            [
                'icon' => 'bi-graph-up',
                'title_en' => 'SEO & Marketing',
                'title_ar' => 'تحسين محركات البحث والتسويق',
                'desc_en' => 'Boost your online visibility with our SEO and digital marketing services. We help you reach your target audience effectively.',
                'desc_ar' => 'عزز ظهورك على الإنترنت من خلال خدمات تحسين محركات البحث والتسويق الرقمي. نساعدك على الوصول إلى جمهورك المستهدف بفعالية.',
            ],
        ];

        return $this->render('pages/services', [
            'services' => $services,
        ]);
    }

    /**
     * Dynamic page by slug
     */
    public function show(string $slug): string
    {
        $page = $this->pageModel->getBySlug($slug);

        if (!$page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $title = $this->getLocalizedField($page, 'title');
        $content = $this->getLocalizedField($page, 'content');
        $metaTitle = $this->getLocalizedField($page, 'meta_title') ?: $title;
        $metaDesc = $this->getLocalizedField($page, 'meta_description');

        $this->setMeta($metaTitle, $metaDesc);

        return $this->render('pages/show', [
            'page' => $page,
            'title' => $title,
            'content' => $content,
        ]);
    }
}
