<?php
function getBreadcrumb() {
    // Get the current page name from URL
    $currentPage = basename($_SERVER['PHP_SELF'], '.php');
    if ($currentPage == 'index') {
        return ''; // Don't show breadcrumbs on homepage
    }

    // Convert URL to readable text
    $pageTitle = ucwords(str_replace(['-', '_'], ' ', $currentPage));

    // Build breadcrumb HTML
    $breadcrumb = '
    <nav aria-label="Breadcrumb" class="mb-4 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <ol class="flex text-sm text-gray-600 space-x-2">
            <li>
                <a href="index.php" class="hover:text-amber-600 font-medium flex items-center">
                    <i class="fas fa-home mr-1"></i> Home
                </a>
            </li>';

    // Add current page
    if ($currentPage != 'index') {
        $breadcrumb .= '
            <li><span class="mx-2 text-gray-400">/</span></li>
            <li>
                <span class="font-semibold text-maroon-800">' . $pageTitle . '</span>
            </li>';
    }

    $breadcrumb .= '
        </ol>
    </nav>';

    return $breadcrumb;
}
?>