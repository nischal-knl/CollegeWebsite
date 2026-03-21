<?php
/**
 * EIC College — Shared Helpers
 * Utility functions available to all pages.
 */

/**
 * Generate a navigation URL for a given page slug.
 * Works with both pretty URLs (mod_rewrite) and query-string routing.
 */
function page_url(string $page): string {
    return 'index.php?page=' . urlencode($page);
}

/**
 * Check if a page slug is currently active (for nav highlighting).
 */
function is_active_page(string $page): bool {
    $current = isset($_GET['page']) ? trim($_GET['page']) : 'home';
    return $current === $page;
}

/**
 * Return 'active' class string if the given page is current.
 */
function active_class(string $page, string $class = 'active'): string {
    return is_active_page($page) ? $class : '';
}

/**
 * Sanitize output for HTML context.
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Return the URL path to a local asset image.
 * Usage: img('logo.png')  → 'assets/images/logo.png'
 *        img('image1.jpg') → 'assets/images/image1.jpg'
 */
function img(string $filename): string {
    return 'assets/images/' . rawurlencode($filename);
}
