<?php
/**
 * Everest Innovative College — Front Controller / Router
 * All requests route through this file.
 */

// Define the base path for includes
define('BASE_PATH', __DIR__);
define('PAGES_PATH', BASE_PATH . '/pages');

// Get the requested page from the URL query parameter, default to 'home'
$page = isset($_GET['page']) ? trim($_GET['page']) : 'home';

// Sanitize: allow only alphanumeric characters, hyphens, and underscores
$page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);

// Map of valid pages to their PHP files
$valid_pages = [
    'home'          => 'home.php',
    'about'         => 'about.php',
    'programs'      => 'programs.php',
    'admissions'    => 'admissions.php',
    'gallery'       => 'gallery.php',
    'notice'        => 'notice.php',
    'contact'       => 'contact.php',
];

// Resolve the page file
if (array_key_exists($page, $valid_pages)) {
    $page_file = PAGES_PATH . '/' . $valid_pages[$page];
} else {
    // Fallback to 404
    $page_file = PAGES_PATH . '/404.php';
    http_response_code(404);
}

// If the file doesn't exist yet, fall back to home
if (!file_exists($page_file)) {
    $page_file = PAGES_PATH . '/home.php';
}

// Load shared layout helpers
require_once BASE_PATH . '/includes/helpers.php';

// Include the resolved page
require_once $page_file;
