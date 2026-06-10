<?php
/*
 |---------------------------------------------------------------
 | APPLICATION ENVIRONMENT
 |---------------------------------------------------------------
 | development, testing, production
 */
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');

/*
 |---------------------------------------------------------------
 | ERROR REPORTING
 |---------------------------------------------------------------
 */
switch (ENVIRONMENT) {
    case 'development':
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        ini_set('display_errors', 1);
        break;
    case 'testing':
    case 'production':
        ini_set('display_errors', 0);
        error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
        break;
    default:
        header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
        echo 'The application environment is not set correctly.';
        exit(1);
}

/*
 |---------------------------------------------------------------
 | LOAD THE BOOTSTRAP FILE
 |---------------------------------------------------------------
 */
define('SELF', pathinfo(__FILE__, PATHINFO_BASENAME));
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// PHP 8.0: thecodingmachine/safe skips classobj stubs; dompdf vendor chain needs Safe\class_alias
if (version_compare(PHP_VERSION, '8.1.0', '<')) {
    $safeClassobj = FCPATH . 'vendor/thecodingmachine/safe/generated/8.1/classobj.php';
    if (is_file($safeClassobj)) {
        require_once $safeClassobj;
    }
}

/*
 |---------------------------------------------------------------
 | SYSTEM DIRECTORY NAME
 |---------------------------------------------------------------
 */
$system_path = FCPATH . 'system';
$application_folder = FCPATH . 'application';
$view_folder = '';

define('SYSDIR', $system_path);

if (is_dir($system_path)) {
    if (DIRECTORY_SEPARATOR !== '/') {
        $system_path = str_replace('/', DIRECTORY_SEPARATOR, $system_path);
    }
    if (substr($system_path, -1, 1) !== DIRECTORY_SEPARATOR) {
        $system_path .= DIRECTORY_SEPARATOR;
    }
}

define('BASEPATH', $system_path);

if (is_dir($application_folder)) {
    if (DIRECTORY_SEPARATOR !== '/') {
        $application_folder = str_replace('/', DIRECTORY_SEPARATOR, $application_folder);
    }
    if (substr($application_folder, -1, 1) !== DIRECTORY_SEPARATOR) {
        $application_folder .= DIRECTORY_SEPARATOR;
    }
}

define('APPPATH', $application_folder);

if ($view_folder !== '') {
    if (DIRECTORY_SEPARATOR !== '/') {
        $view_folder = str_replace('/', DIRECTORY_SEPARATOR, $view_folder);
    }
    if (substr($view_folder, -1, 1) !== DIRECTORY_SEPARATOR) {
        $view_folder .= DIRECTORY_SEPARATOR;
    }
    define('VIEWPATH', $view_folder);
} else {
    define('VIEWPATH', APPPATH . 'views' . DIRECTORY_SEPARATOR);
}

ob_start();
require_once BASEPATH . 'core/CodeIgniter.php';
