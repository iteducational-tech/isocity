<?php
/**
 * ISO CITY — General Helper Functions
 */

/** Sanitize output to prevent XSS. A NULL (an empty database column) prints as ''. */
function e(?string $str): string
{
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Trim + strip tags from user input */
function cleanInput(string $input): string
{
    return trim(strip_tags($input));
}

/** Generate a URL-safe slug from a string */
function generateSlug(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    $text = preg_replace('/[^\p{L}\p{N}\s\-]/u', '', $text);
    $text = preg_replace('/[\s\-]+/', '-', $text);
    return trim($text, '-') ?: uniqid('slug-');
}

/**
 * Upload an image file.
 * Returns the public URL on success, false on failure.
 */
function uploadImage(array $file, string $directory, int $maxSizeMB = 5): string|false
{
    if ($file['error'] !== UPLOAD_ERR_OK)    return false;
    if ($file['size']  >  $maxSizeMB * 1048576) return false;

    // Validate MIME via finfo (not just extension)
    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mimeType, $allowed, true)) return false;

    $extMap = ['image/jpeg' => 'jpg', 'image/jpg' => 'jpg', 'image/png' => 'png',
               'image/gif'  => 'gif', 'image/webp' => 'webp'];
    $ext = $extMap[$mimeType];

    $uploadDir = UPLOADS_PATH . '/' . $directory . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename    = uniqid('img_', true) . '.' . $ext;
    $destination = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // site-relative ("uploads/products/x.jpg"): imgUrl() adds the folder
        // the site lives in, so the image works at a domain root and in a sub-folder
        return 'uploads/' . $directory . '/' . $filename;
    }
    return false;
}

/** Delete an uploaded image by its public URL */
function deleteUploadedImage(string $url): void
{
    // only files this site uploaded itself: never the product photos under assets/
    $rel = ltrim($url, '/');
    if (!str_starts_with($rel, 'uploads/') || str_contains($rel, '..')) return;
    $full = BASE_PATH . '/' . $rel;
    if (is_file($full)) {
        unlink($full);
    }
}

/**
 * URL prefix of the site root when the project is served from a sub-folder
 * (e.g. "/my-site" under WAMP); empty string when served from a domain root.
 */
function siteBaseUrl(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $base = '';
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $appRoot = defined('BASE_PATH') ? realpath(BASE_PATH) : false;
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

/** The landing page that presents a product category, by category slug. */
function categoryLandingPage(string $slug): string
{
    static $map = [
        'tablets'            => 'tablets-details.php',
        'laptops'            => 'laptops-details.php',
        'mini-pcs'           => 'mini-pcs-details.php',
        'edu-screens'        => 'screens-details.php',
        'monitors'           => 'screens-details.php',
        'desktop-aio'        => 'aio-details.php',
        'education-products' => 'education-details.php',
    ];
    return $map[$slug] ?? 'products.php';
}

/**
 * A site-relative asset path with ?v=<last modified time> added, so a browser
 * fetches the file again as soon as it changes. Paths that already carry a
 * query, absolute URLs and missing files are returned unchanged.
 */
function asset_url(string $path): string
{
    if ($path === '' || strpos($path, '?') !== false || preg_match('#^([a-z]+:)?//#i', $path)) {
        return $path;
    }
    $root = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2);
    $file = $root . '/' . ltrim(rawurldecode($path), '/');
    return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}

/** Return image URL or placeholder; relative paths are resolved from the site root */
function imgUrl(?string $url): string
{
    if (empty($url)) {
        return 'https://placehold.co/400x300/e5e7eb/9ca3af?text=No+Image';
    }
    if (preg_match('#^(https?:)?//#i', $url)) {
        return $url;
    }
    if (str_starts_with($url, '/uploads/')) {        // uploads saved before 2026-12-13
        return siteBaseUrl() . $url;
    }
    if ($url[0] === '/') {
        return $url;
    }
    return siteBaseUrl() . '/' . asset_url($url);
}

// ── Flash messages ───────────────────────────────────────

function flashSuccess(string $msg): void { $_SESSION['flash_success'] = $msg; }
function flashError(string $msg):   void { $_SESSION['flash_error']   = $msg; }

function getFlash(): array
{
    $result = [];
    if (!empty($_SESSION['flash_success'])) {
        $result = [
            'type'    => 'success',
            'message' => (string)$_SESSION['flash_success'],
        ];
    } elseif (!empty($_SESSION['flash_error'])) {
        $result = [
            'type'    => 'error',
            'message' => (string)$_SESSION['flash_error'],
        ];
    }

    unset($_SESSION['flash_success'], $_SESSION['flash_error']);
    return $result;
}

// ── Fetch helpers ────────────────────────────────────────

/** Fetch a single setting value from DB */
function getSetting(string $key, string $default = ''): string
{
    static $cache = [];
    if (isset($cache[$key])) return $cache[$key];
    try {
        $db   = getDB();
        $stmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1');
        $stmt->execute([$key]);
        $row  = $stmt->fetch();
        $cache[$key] = $row ? (string)$row['setting_value'] : $default;
    } catch (Throwable) {
        $cache[$key] = $default;
    }
    return $cache[$key];
}

// Product request forms

function productRequestDefaults(): array
{
    return [
        'full_name'    => '',
        'organization' => '',
        'email'        => '',
        'phone'        => '',
        'quantity'     => '1',
        'message'      => '',
    ];
}

function ensureProductRequestsTable(PDO $db): void
{
    static $ready = false;
    if ($ready) return;

    $db->exec(
        "CREATE TABLE IF NOT EXISTS product_requests (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            source_page VARCHAR(255) NOT NULL,
            product_name VARCHAR(255) NOT NULL,
            product_reference VARCHAR(255) NOT NULL,
            product_category VARCHAR(255) DEFAULT NULL,
            full_name VARCHAR(255) NOT NULL,
            organization VARCHAR(255) DEFAULT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(100) DEFAULT NULL,
            quantity INT UNSIGNED NOT NULL DEFAULT 1,
            message TEXT NOT NULL,
            status ENUM('new','reviewed','closed') NOT NULL DEFAULT 'new',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_product_requests_status (status),
            KEY idx_product_requests_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $ready = true;
}

function saveProductRequest(array $payload): void
{
    $db = tryGetDB();
    if (!$db) {
        throw new RuntimeException('Database unavailable');
    }
    ensureProductRequestsTable($db);

    $stmt = $db->prepare(
        'INSERT INTO product_requests (
            source_page,
            product_name,
            product_reference,
            product_category,
            full_name,
            organization,
            email,
            phone,
            quantity,
            message
        ) VALUES (?,?,?,?,?,?,?,?,?,?)'
    );

    $stmt->execute([
        $payload['source_page'],
        $payload['product_name'],
        $payload['product_reference'],
        $payload['product_category'] ?? null,
        $payload['full_name'],
        $payload['organization'] ?? null,
        $payload['email'],
        $payload['phone'] ?? null,
        max(1, (int)($payload['quantity'] ?? 1)),
        $payload['message'],
    ]);
}

function ensureContactMessagesTable(PDO $db): void
{
    static $ready = false;
    if ($ready) return;

    $db->exec(
        "CREATE TABLE IF NOT EXISTS contact_messages (
            id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name         VARCHAR(255) NOT NULL,
            email        VARCHAR(255) NOT NULL,
            phone        VARCHAR(100) DEFAULT NULL,
            organization VARCHAR(255) DEFAULT NULL,
            subject      VARCHAR(255) DEFAULT NULL,
            message      TEXT NOT NULL,
            source       VARCHAR(40) NOT NULL DEFAULT 'contact',
            lang         CHAR(2) DEFAULT NULL,
            status       ENUM('new','read','replied') NOT NULL DEFAULT 'new',
            created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_contact_status (status),
            KEY idx_contact_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    // tables created before 2026-11-26 lack the three newer columns
    $columns = $db->query('SHOW COLUMNS FROM contact_messages')->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('organization', $columns, true)) {
        $db->exec('ALTER TABLE contact_messages ADD COLUMN organization VARCHAR(255) DEFAULT NULL AFTER phone');
    }
    if (!in_array('source', $columns, true)) {
        $db->exec("ALTER TABLE contact_messages ADD COLUMN source VARCHAR(40) NOT NULL DEFAULT 'contact' AFTER message");
    }
    if (!in_array('lang', $columns, true)) {
        $db->exec('ALTER TABLE contact_messages ADD COLUMN lang CHAR(2) DEFAULT NULL AFTER source');
    }

    $ready = true;
}

/** Stores a message from the contact or general-inquiry form and returns its id. */
function saveContactMessage(array $data): int
{
    $db = tryGetDB();
    if (!$db) {
        throw new RuntimeException('Database unavailable');
    }
    ensureContactMessagesTable($db);

    $stmt = $db->prepare(
        'INSERT INTO contact_messages (name, email, phone, organization, subject, message, source, lang)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $data['name'],
        $data['email'],
        $data['phone'] ?? null,
        $data['organization'] ?? null,
        $data['subject'] ?? null,
        $data['message'],
        $data['source'] ?? 'contact',
        $data['lang'] ?? null,
    ]);
    return (int)$db->lastInsertId();
}

// Social links

/**
 * The social links to show on the site: [network => url], only for networks
 * whose URL was really filled in under Admin > Settings. An empty value or the
 * old "#" placeholder shows nothing, so the site never links to nowhere.
 */
function siteSocialLinks(): array
{
    static $links = null;
    if ($links !== null) {
        return $links;
    }
    $links = [];
    $db = tryGetDB();
    if (!$db) {
        return $links;
    }
    try {
        $settings = $db->query('SELECT setting_key, setting_value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (Throwable $e) {
        return $links;
    }
    $keys = [
        'linkedin'  => ['social_linkedin', 'linkedin_url'],
        'facebook'  => ['social_facebook', 'facebook_url'],
        'instagram' => ['social_instagram', 'instagram_url'],
        'x'         => ['social_twitter', 'twitter_url'],
        'youtube'   => ['social_youtube', 'youtube_url'],
    ];
    foreach ($keys as $network => $candidates) {
        foreach ($candidates as $key) {
            $url = trim((string)($settings[$key] ?? ''));
            if (preg_match('#^https?://[^\s]+$#i', $url)) {
                $links[$network] = $url;
                break;
            }
        }
    }
    return $links;
}

/** The brand name of a social network (brand names stay in Latin script in both languages). */
function socialNetworkName(string $network): string
{
    static $names = ['linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'youtube' => 'YouTube'];
    return $names[$network] ?? ucfirst($network);
}

/** A line icon (24x24, stroke-based) for a social network. */
function socialNetworkIcon(string $network): string
{
    static $icons = [
        'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'linkedin'  => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
        'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
        'x'         => '<path d="M4 4l11.733 16h4.267l-11.733 -16z"/><path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772"/>',
        'youtube'   => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
         . ($icons[$network] ?? '') . '</svg>';
}

function processProductRequestForm(array $productContext): array
{
    $state = [
        'submitted' => false,
        'errors'    => [],
        'values'    => productRequestDefaults(),
    ];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return $state;
    }

    foreach ($state['values'] as $field => $default) {
        $value = trim((string)($_POST[$field] ?? ''));
        $state['values'][$field] = $field === 'message' ? $value : cleanInput($value);
    }

    if ($state['values']['full_name'] === '') {
        $state['errors'][] = function_exists('t') ? t('common.err_full_name') : 'Full name is required.';
    }
    if ($state['values']['email'] === '' || !filter_var($state['values']['email'], FILTER_VALIDATE_EMAIL)) {
        $state['errors'][] = function_exists('t') ? t('common.err_email') : 'A valid email address is required.';
    }
    if ($state['values']['message'] === '') {
        $state['errors'][] = function_exists('t') ? t('common.err_message') : 'Please add your request details.';
    }
    if ($state['values']['quantity'] !== '' && (!ctype_digit($state['values']['quantity']) || (int)$state['values']['quantity'] < 1)) {
        $state['errors'][] = function_exists('t') ? t('common.err_quantity') : 'Requested quantity must be a positive number.';
    }

    if ($state['errors']) {
        return $state;
    }

    try {
        saveProductRequest([
            'source_page'       => $productContext['source_page'],
            'product_name'      => $productContext['product_name'],
            'product_reference' => $productContext['product_reference'],
            'product_category'  => $productContext['product_category'] ?? '',
            'full_name'         => $state['values']['full_name'],
            'organization'      => $state['values']['organization'],
            'email'             => $state['values']['email'],
            'phone'             => $state['values']['phone'],
            'quantity'          => $state['values']['quantity'],
            'message'           => $state['values']['message'],
        ]);
        $state['submitted'] = true;
        $state['values'] = productRequestDefaults();
    } catch (Throwable $e) {
        error_log('[ISO CITY product request] ' . $e->getMessage());
        $state['errors'][] = function_exists('t') ? t('common.err_save') : 'We could not save your request right now. Please try again.';
    }

    return $state;
}
