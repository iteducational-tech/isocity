<?php
/**
 * ISO CITY — site language (English / Arabic)
 *
 * How the language is chosen, in order:
 *   1. ?lang=en|ar on the URL  → the page is shown in that language and the
 *      choice is stored in a cookie, so page.php?lang=ar is a real address of
 *      the Arabic version (search engines and shared links rely on it)
 *   2. the isocity_lang cookie
 *   3. the browser's preferred language (Arabic browsers start in Arabic)
 *   4. English
 *
 * Strings live in app/lang/<lang>/*.php, one file per page, each returning
 * ['key' => 'text']. t('page.key') returns the string for the current
 * language and falls back to English, then to the key itself, so a missing
 * translation never breaks a page. tl($row, 'name') picks name_ar / name_en
 * from a database row the same way.
 */

const I18N_LANGS  = ['en', 'ar'];
const I18N_COOKIE = 'isocity_lang';

function i18n_init(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $lang = null;
    if (isset($_GET['lang']) && in_array($_GET['lang'], I18N_LANGS, true)) {
        $lang = $_GET['lang'];
        setcookie(I18N_COOKIE, $lang, [
            'expires'  => time() + 365 * 86400,
            'path'     => '/',
            'samesite' => 'Lax',
        ]);
        $_COOKIE[I18N_COOKIE] = $lang;
    } elseif (isset($_COOKIE[I18N_COOKIE]) && in_array($_COOKIE[I18N_COOKIE], I18N_LANGS, true)) {
        $lang = $_COOKIE[I18N_COOKIE];
    } else {
        // English first for everyone (the user's call, 2026-12-06); Arabic is a
        // choice made with the toggle, which the cookie then remembers. The
        // browser's Accept-Language no longer decides.
        $lang = 'en';
    }
    $GLOBALS['__i18n_lang'] = $lang;

    if (!headers_sent()) {
        header('Content-Language: ' . $lang);
        if (!isset($_GET['lang'])) {
            // the same address answers in either language, depending on the cookie
            header('Vary: Cookie', false);
        }
    }
}

function current_lang(): string
{
    return $GLOBALS['__i18n_lang'] ?? 'en';
}

function is_rtl(): bool
{
    return current_lang() === 'ar';
}

/** All strings of one language: every file in app/lang/<lang>/ merged. */
function i18n_strings(string $lang): array
{
    static $cache = [];
    if (!isset($cache[$lang])) {
        $cache[$lang] = [];
        foreach (glob(__DIR__ . '/../lang/' . $lang . '/*.php') ?: [] as $file) {
            $strings = require $file;
            if (is_array($strings)) {
                $cache[$lang] += $strings;
            }
        }
    }
    return $cache[$lang];
}

/** A translated string. {name} placeholders are filled from $params. */
function t(string $key, array $params = []): string
{
    $lang = current_lang();
    $text = i18n_strings($lang)[$key] ?? null;
    if ($text === null && $lang !== 'en') {
        $text = i18n_strings('en')[$key] ?? null;
    }
    if ($text === null) {
        $text = $key;
    }
    foreach ($params as $name => $value) {
        $text = str_replace('{' . $name . '}', (string)$value, $text);
    }
    return $text;
}

/** The localized column of a database row: name_ar for Arabic, else name_en. */
function tl(array $row, string $field): string
{
    $value = $row[$field . '_' . current_lang()] ?? '';
    if ($value === null || $value === '') {
        $value = $row[$field . '_en'] ?? ($row[$field] ?? '');
    }
    return (string)$value;
}

/** The URL that switches this page to $lang, ready for an href attribute. */
function lang_switch_url(string $lang): string
{
    $query         = $_GET;
    $query['lang'] = $lang;
    $path          = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
    return htmlspecialchars($path . '?' . http_build_query($query), ENT_QUOTES, 'UTF-8');
}

/**
 * A counted string. Arabic has six plural forms and English two, so the key
 * takes a suffix for the form the number needs, and {n} is filled in:
 *   tn('products.count', 3) → products.count_few in Arabic, products.count_other in English
 * A form the language file does not define falls back to _other.
 */
function tn(string $key, int $n, array $params = []): string
{
    if (current_lang() === 'ar') {
        $r = $n % 100;
        if ($n === 0) {
            $form = 'zero';
        } elseif ($n === 1) {
            $form = 'one';
        } elseif ($n === 2) {
            $form = 'two';
        } elseif ($r >= 3 && $r <= 10) {
            $form = 'few';
        } elseif ($r >= 11) {
            $form = 'many';
        } else {
            $form = 'other';
        }
    } else {
        $form = $n === 1 ? 'one' : 'other';
    }
    $strings = i18n_strings(current_lang());
    $full    = isset($strings[$key . '_' . $form]) ? $key . '_' . $form : $key . '_other';
    return t($full, ['n' => $n] + $params);
}

/** A date written out in the current language: 27 November 2026 / 27 تشرين الثاني 2026. */
function long_date(string $ymd): string
{
    $parts = array_map('intval', explode('-', $ymd) + [0, 0, 0]);
    [$year, $month, $day] = $parts;
    $months = explode('|', t('common.months'));
    return $day . ' ' . ($months[$month - 1] ?? '') . ' ' . $year;
}

i18n_init();
