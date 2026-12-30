<?php
/**
 * ISO CITY — the public address of the site.
 *
 * It is used wherever a page has to name its own full address: the canonical
 * link, the hreflang links that pair the English and Arabic versions, the
 * share (Open Graph) tags, robots.txt and the sitemap.
 *
 * Leave it empty to follow the address the site is being visited on — that is
 * right for local work under WAMP. On the live server set it once so every
 * page names one official address, for example:
 *
 *     define('SITE_URL', 'https://isocity.ai');
 *
 * No trailing slash. If the site lives in a folder, include the folder:
 * 'https://example.com/isocity'.
 */
if (!defined('SITE_URL')) {
   # define('SITE_URL', 'https://isocore.solutions/api/isocity.ai/');
    define('SITE_URL', 'https://isocity.ai');
}
