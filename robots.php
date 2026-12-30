<?php
/**
 * ISO CITY — robots.txt, generated so the sitemap line always carries the
 * address the site is really served from (served as /robots.txt through
 * .htaccess). Crawlers are kept out of the admin area and of internal folders.
 *
 * The reference-only pages are NOT listed here on purpose: they carry a
 * "noindex" tag instead, and a crawler has to be allowed to fetch a page to
 * read that tag. The same goes for store.php, whose redirect it must follow.
 */
require_once __DIR__ . '/app/helpers/seo.php';

$base = site_base_path();

header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\n";
foreach (['admin/', 'app/', 'database/', 'tools/', 'content-archive/', 'isocity-v2/'] as $folder) {
    echo 'Disallow: ' . $base . '/' . $folder . "\n";
}
echo "\n";
echo 'Sitemap: ' . site_url('sitemap.php') . "\n";
