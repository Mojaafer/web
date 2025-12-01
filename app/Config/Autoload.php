<?php

namespace Config;

use CodeIgniter\Config\AutoloadConfig;

/**
 * Autoload Configuration
 */
class Autoload extends AutoloadConfig
{
    /**
     * PSR-4 Autoloading
     */
    public $psr4 = [
        APP_NAMESPACE => APPPATH,
    ];

    /**
     * Class Map
     */
    public $classmap = [];

    /**
     * Files to Load
     */
    public $files = [];

    /**
     * Helpers to Load
     */
    public $helpers = ['language', 'url', 'form', 'html'];
}
