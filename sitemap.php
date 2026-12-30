<?php
/**
 * ISO CITY — XML sitemap (also served as /sitemap.xml through .htaccess).
 *
 * Lists every public page in both languages, each entry naming its English and
 * Arabic twin so search engines pair them. Products come from the database;
 * when it is unreachable the sitemap still lists the fixed pages.
 */
require_once __DIR__ . '/app/helpers/seo.php';
require_once __DIR__ . '/app/config/database.php';

$pages = [
    // page                     priority  change frequency
    ['index.php',               '1.0', 'weekly'],
    ['products.php',            '0.9', 'weekly'],
    ['solutions.php',           '0.9', 'monthly'],
    ['about.php',               '0.8', 'monthly'],
    ['partners.php',            '0.8', 'monthly'],
    ['partnerships.php',        '0.8', 'monthly'],
    ['contact.php',             '0.8', 'monthly'],
    ['sector-education.php',    '0.7', 'monthly'],
    ['sector-cyber-ai.php',     '0.7', 'monthly'],
    ['sector-industrial.php',   '0.7', 'monthly'],
    ['value-creation.php',      '0.7', 'monthly'],
    ['education-solutions.php', '0.7', 'monthly'],
    ['industrial-solutions.php','0.7', 'monthly'],
    ['ai-solutions.php',        '0.7', 'monthly'],
    ['agritech-solutions.php',  '0.7', 'monthly'],
    ['tablets-details.php',     '0.7', 'monthly'],
    ['laptops-details.php',     '0.7', 'monthly'],
    ['mini-pcs-details.php',    '0.7', 'monthly'],
    ['screens-details.php',     '0.7', 'monthly'],
    ['aio-details.php',         '0.7', 'monthly'],
    ['education-details.php',   '0.7', 'monthly'],
    ['faq.php',                 '0.6', 'monthly'],
    ['consultation.php',        '0.6', 'yearly'],
    ['general-inquiry.php',     '0.5', 'yearly'],
    ['privacy.php',             '0.2', 'yearly'],
    ['terms.php',               '0.2', 'yearly'],
];

$entries = [];
foreach ($pages as [$page, $priority, $frequency]) {
    $file = __DIR__ . '/' . $page;
    if (!is_file($file)) {
        continue;   // a page that does not exist is never advertised
    }
    $entries[] = ['page' => $page, 'query' => [], 'priority' => $priority, 'frequency' => $frequency,
                  'lastmod' => date('Y-m-d', (int)filemtime($file))];
}

if ($db = tryGetDB()) {
    try {
        $rows = $db->query(
            'SELECT p.slug, p.updated_at FROM products p JOIN categories c ON c.id = p.category_id
              WHERE p.status = 1 AND c.status = 1 ORDER BY c.sort_order, p.sort_order, p.id'
        )->fetchAll();
        foreach ($rows as $row) {
            $entries[] = ['page' => 'product-detail.php', 'query' => ['slug' => $row['slug']], 'priority' => '0.6',
                          'frequency' => 'monthly', 'lastmod' => date('Y-m-d', strtotime((string)$row['updated_at']) ?: time())];
        }
    } catch (Throwable $e) {
        error_log('[ISO CITY sitemap] ' . $e->getMessage());
    }
}

$x = static function (string $value): string {
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
};

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach ($entries as $entry) {
    $urls = [
        'en'        => page_address($entry['page'], 'en', $entry['query']),
        'ar'        => page_address($entry['page'], 'ar', $entry['query']),
        'x-default' => page_address($entry['page'], null, $entry['query']),
    ];
    foreach (['en', 'ar'] as $lang) {
        echo "  <url>\n";
        echo '    <loc>' . $x($urls[$lang]) . "</loc>\n";
        foreach ($urls as $hreflang => $href) {
            echo '    <xhtml:link rel="alternate" hreflang="' . $hreflang . '" href="' . $x($href) . '"/>' . "\n";
        }
        echo '    <lastmod>' . $entry['lastmod'] . "</lastmod>\n";
        echo '    <changefreq>' . $entry['frequency'] . "</changefreq>\n";
        echo '    <priority>' . $entry['priority'] . "</priority>\n";
        echo "  </url>\n";
    }
}
echo "</urlset>\n";
