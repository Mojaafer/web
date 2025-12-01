<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\App;

/**
 * Language Filter
 *
 * Handles language detection and setting for bilingual support.
 */
class LanguageFilter implements FilterInterface
{
    /**
     * Supported locales
     */
    protected array $supportedLocales;

    /**
     * Default locale
     */
    protected string $defaultLocale;

    public function __construct()
    {
        $config = config(App::class);
        $this->supportedLocales = $config->supportedLocales;
        $this->defaultLocale = $config->defaultLocale;
    }

    /**
     * Before filter - sets the locale from URL
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Get locale from URL segment
        $segments = $request->getUri()->getSegments();
        $locale = $segments[0] ?? $this->defaultLocale;

        // Validate locale
        if (!in_array($locale, $this->supportedLocales, true)) {
            $locale = $this->defaultLocale;
        }

        // Set the locale
        $request->setLocale($locale);
        service('language')->setLocale($locale);

        // Store in session for persistence
        $session = session();
        $session->set('locale', $locale);

        return $request;
    }

    /**
     * After filter
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}
