<?php
declare(strict_types=1);

// Enquiry-page form handler. Keep this file in the tiabroad.com document root.
if (!defined('TIABROAD_FORM_TYPE')) {
    define('TIABROAD_FORM_TYPE', 'Website enquiry form');
}

$privateHandler = dirname(__DIR__, 2) . '/private/contact-form-handler-common.php';
if (!is_file($privateHandler)) {
    error_log('TI Abroad: private form handler was not found. Check the CloudPanel site-user path.');
    http_response_code(500);
    exit('The form service is not configured. Please contact the website administrator.');
}

require $privateHandler;
