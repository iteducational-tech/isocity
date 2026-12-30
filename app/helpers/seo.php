<?php
/**
 * ISO CITY — search and sharing tags.
 *
 * seo_head() prints what every page needs in its <head>: the description, the
 * canonical link, the hreflang pair that tells search engines the English and
 * Arabic versions are the same page, the Open Graph / Twitter card tags used
 * when a link is shared, the icons, and the organization's structured data.
 *
 * Addresses of the two language versions:
 *     page.php?lang=en   English
 *     page.php?lang=ar   Arabic
 *     page.php           follows the visitor (cookie, then browser language)
 */

require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/i18n.php';

/** Pages kept for reference only; search engines are asked not to list them. */
const SEO_NOINDEX_PAGES = ['production.php', 'college.php', 'product_page.php', 'isocity-laptops.php', 'isocity-tablets.php'];

/** scheme://host of the site (no trailing slash). */
function site_origin(): string
{
    static $origin = null;
    if ($origin !== null) {
        return $origin;
    }
    if (SITE_URL !== '' && preg_match('#^(https?://[^/]+)#i', SITE_URL, $m)) {
        return $origin = rtrim($m[1], '/');
    }
    $https  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
           || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    $host   = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
    return $origin = ($https ? 'https' : 'http') . '://' . ($host !== '' ? $host : 'localhost');
}

/** The folder the site is served from, URL-encoded: '' at a domain root, '/my%20site' in a sub-folder. */
function site_base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    if (SITE_URL !== '') {
        $path = (string)parse_url(SITE_URL, PHP_URL_PATH);
        return $base = rtrim($path, '/');
    }
    $base    = '';
    $docRoot = realpath((string)($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $appRoot = realpath(dirname(__DIR__, 2));
    if ($docRoot && $appRoot) {
        $docRoot = rtrim(str_replace('\\', '/', $docRoot), '/');
        $appRoot = str_replace('\\', '/', $appRoot);
        if (stripos($appRoot, $docRoot) === 0) {
            $rel = trim(substr($appRoot, strlen($docRoot)), '/');
            if ($rel !== '') {
                $base = '/' . implode('/', array_map('rawurlencode', explode('/', $rel)));
            }
        }
    }
    return $base;
}

/** The full address of a file under the site root: site_url('assets/brand/isocity-logo.png'). */
function site_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    $path = implode('/', array_map('rawurlencode', explode('/', $path)));
    return site_origin() . site_base_path() . '/' . $path;
}

/**
 * The full address of a page in one language. $lang null gives the address
 * that follows the visitor. $query holds the parameters that identify the
 * page (a product's slug); everything else is left out of canonical links.
 */
function page_address(string $page, ?string $lang = null, array $query = []): string
{
    if ($page === 'index.php') {
        $page = '';
    }
    if ($lang !== null) {
        $query['lang'] = $lang;
    }
    return site_url($page) . ($query ? '?' . http_build_query($query) : '');
}

/** The address of the page being rendered, in $lang (null: follows the visitor). */
function current_page_address(?string $lang = null): string
{
    $page  = basename((string)($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
    $query = [];
    foreach ((array)($GLOBALS['canonical_params'] ?? ['slug']) as $param) {
        if (isset($_GET[$param]) && is_string($_GET[$param]) && $_GET[$param] !== '') {
            $query[$param] = $_GET[$param];
        }
    }
    return page_address($page, $lang, $query);
}

/** Text fit for a meta tag: no tags, entities decoded, whitespace collapsed, cut near $max characters. */
function seo_text(string $html, int $max = 300): string
{
    $text = html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />'], ' ', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = trim((string)preg_replace('/\s+/u', ' ', $text));
    if (mb_strlen($text, 'UTF-8') > $max) {
        $text = rtrim(mb_substr($text, 0, $max - 1, 'UTF-8'), " ,;:.،؛") . '…';
    }
    return $text;
}

/** One JSON-LD block. */
function seo_jsonld(array $data): string
{
    return '<script type="application/ld+json">'
         . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP)
         . "</script>\n";
}

/**
 * The <head> tags of a page.
 *   title        the page title (required)
 *   description  plain or HTML text; trimmed for the tag
 *   image        share image, a path under the site root or a full URL
 *   type         Open Graph type, 'website' by default
 *   robots       e.g. 'noindex, follow'; decided automatically when empty
 *   jsonld       extra structured-data blocks (each an array)
 */
function seo_head(array $page): string
{
    $lang        = current_lang();
    $other       = $lang === 'ar' ? 'en' : 'ar';
    $title       = seo_text((string)($page['title'] ?? ''), 160);
    $description = seo_text((string)($page['description'] ?? ''), 300);
    $image       = (string)($page['image'] ?? 'assets/og-image.jpg');
    if (!preg_match('#^https?://#i', $image)) {
        $image = site_url($image);
    }
    $type      = (string)($page['type'] ?? 'website');
    $canonical = current_page_address($lang);
    $script    = basename((string)($_SERVER['SCRIPT_NAME'] ?? 'index.php'));

    $robots = (string)($page['robots'] ?? '');
    if ($robots === '') {
        // reference-only pages and "thank you" states are not for search results
        if (in_array($script, SEO_NOINDEX_PAGES, true) || isset($_GET['sent'])) {
            $robots = 'noindex, follow';
        }
    }

    $h = static function (string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    };

    $out  = '<meta name="description" content="' . $h($description) . "\">\n";
    if ($robots !== '') {
        $out .= '<meta name="robots" content="' . $h($robots) . "\">\n";
    }
    $out .= '<link rel="canonical" href="' . $h($canonical) . "\">\n";
    $out .= '<link rel="alternate" hreflang="en" href="' . $h(current_page_address('en')) . "\">\n";
    $out .= '<link rel="alternate" hreflang="ar" href="' . $h(current_page_address('ar')) . "\">\n";
    $out .= '<link rel="alternate" hreflang="x-default" href="' . $h(current_page_address(null)) . "\">\n";

    $out .= '<meta property="og:site_name" content="ISO CITY">' . "\n";
    $out .= '<meta property="og:type" content="' . $h($type) . "\">\n";
    $out .= '<meta property="og:title" content="' . $h($title) . "\">\n";
    $out .= '<meta property="og:description" content="' . $h($description) . "\">\n";
    $out .= '<meta property="og:url" content="' . $h($canonical) . "\">\n";
    $out .= '<meta property="og:image" content="' . $h($image) . "\">\n";
    if (substr($image, -19) === 'assets/og-image.jpg') {
        $out .= '<meta property="og:image:width" content="1200">' . "\n";
        $out .= '<meta property="og:image:height" content="630">' . "\n";
    }
    $out .= '<meta property="og:locale" content="' . ($lang === 'ar' ? 'ar_JO' : 'en_US') . "\">\n";
    $out .= '<meta property="og:locale:alternate" content="' . ($other === 'ar' ? 'ar_JO' : 'en_US') . "\">\n";
    $out .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
    $out .= '<meta name="twitter:title" content="' . $h($title) . "\">\n";
    $out .= '<meta name="twitter:description" content="' . $h($description) . "\">\n";
    $out .= '<meta name="twitter:image" content="' . $h($image) . "\">\n";

    $out .= '<meta name="theme-color" content="#0e1d3a">' . "\n";
    $out .= '<link rel="icon" type="image/png" sizes="32x32" href="' . $h(site_url('assets/icons/favicon-32.png')) . "\">\n";
    $out .= '<link rel="icon" type="image/png" sizes="192x192" href="' . $h(site_url('assets/icons/favicon-192.png')) . "\">\n";
    $out .= '<link rel="apple-touch-icon" sizes="180x180" href="' . $h(site_url('assets/icons/apple-touch-icon.png')) . "\">\n";

    $out .= seo_jsonld([
        '@context'    => 'https://schema.org',
        '@type'       => 'Organization',
        '@id'         => site_url('') . '#organization',
        'name'        => 'ISO CITY',
        'url'         => site_url(''),
        'logo'        => site_url('assets/brand/isocity-logo.png'),
        'image'       => site_url('assets/og-image.jpg'),
        'description' => seo_text(t('header.meta_description'), 300),
        'email'       => 'info@isocity.ai',
        'telephone'   => '+962798008400',
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressLocality' => 'Al-Fuheis',
            'addressRegion'   => 'Balqa',
            'addressCountry'  => 'JO',
        ],
        'parentOrganization' => ['@type' => 'Organization', 'name' => 'SFG Holding'],
        'areaServed'         => ['JO', 'SA', 'AE', 'QA'],
    ]);
    foreach ((array)($page['jsonld'] ?? []) as $block) {
        if (is_array($block) && $block) {
            $out .= seo_jsonld($block);
        }
    }
    return $out;
}
