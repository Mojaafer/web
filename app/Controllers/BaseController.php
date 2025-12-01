<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Base Controller
 *
 * Provides common functionality for all controllers.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation.
     *
     * @var list<string>
     */
    protected $helpers = ['language', 'url', 'form', 'html'];

    /**
     * Current locale
     */
    protected string $locale = 'en';

    /**
     * Is RTL layout
     */
    protected bool $isRtl = false;

    /**
     * Text direction
     */
    protected string $textDirection = 'ltr';

    /**
     * View data
     */
    protected array $viewData = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Set locale
        $this->locale = $request->getLocale();

        // Check if RTL
        $this->isRtl = in_array($this->locale, RTL_LANGUAGES, true);
        $this->textDirection = $this->isRtl ? 'rtl' : 'ltr';

        // Set common view data
        $this->viewData = [
            'locale' => $this->locale,
            'isRtl' => $this->isRtl,
            'textDirection' => $this->textDirection,
            'currentUrl' => current_url(),
            'siteName' => lang('App.siteName'),
        ];
    }

    /**
     * Render view with layout
     */
    protected function render(string $view, array $data = []): string
    {
        $data = array_merge($this->viewData, $data);

        // Render content view
        $data['content'] = view($view, $data);

        // Render with main layout
        return view('layouts/main', $data);
    }

    /**
     * Get localized field value
     */
    protected function getLocalizedField(array $row, string $field): string
    {
        $localizedField = $field . '_' . $this->locale;
        return $row[$localizedField] ?? $row[$field . '_en'] ?? '';
    }

    /**
     * Set page meta data
     */
    protected function setMeta(string $title, string $description = ''): void
    {
        $this->viewData['metaTitle'] = $title;
        $this->viewData['metaDescription'] = $description;
    }
}
