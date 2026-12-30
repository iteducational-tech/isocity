<?php
/**
 * ISO CITY — the public forms: consultation request, general inquiry, contact.
 *
 * Every submission is validated on the server, passed through two quiet spam
 * traps (a hidden field people never fill in, and a signed timestamp that
 * turns away instant or stale submissions) and stored in MySQL, where the
 * admin panel lists it.
 *
 * The option lists below are the single source for both sides: the page shows
 * the translated label, the database keeps the short value, and the admin
 * panel shows the English label.
 *
 * @i18n-keys  (the 'prefix.key' strings in this file are language keys)
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

/* ── option lists: value => [English label for staff, language key] ───────── */

function formOptions(string $list): array
{
    static $lists = null;
    if ($lists === null) {
        $lists = [
            'org_type' => [
                'government'  => ['Government or public body',              'consultation.org_government'],
                'education'   => ['School, university or training institute', 'consultation.org_education'],
                'enterprise'  => ['Enterprise',                             'consultation.org_enterprise'],
                'distributor' => ['Distributor or reseller',                'consultation.org_distributor'],
                'ngo'         => ['NGO or development program',             'consultation.org_ngo'],
                'other'       => ['Other',                                  'contact.other'],
            ],
            'country' => [
                'JO' => ['Jordan',               'countries.jo'],
                'SA' => ['Saudi Arabia',         'countries.sa'],
                'AE' => ['United Arab Emirates', 'countries.ae'],
                'QA' => ['Qatar',                'countries.qa'],
                'BH' => ['Bahrain',              'countries.bh'],
                'KW' => ['Kuwait',               'countries.kw'],
                'OM' => ['Oman',                 'countries.om'],
                'EG' => ['Egypt',                'countries.eg'],
                'IQ' => ['Iraq',                 'countries.iq'],
                'LB' => ['Lebanon',              'countries.lb'],
                'PS' => ['Palestine',            'countries.ps'],
                'SY' => ['Syria',                'countries.sy'],
                'YE' => ['Yemen',                'countries.ye'],
                'LY' => ['Libya',                'countries.ly'],
                'TN' => ['Tunisia',              'countries.tn'],
                'DZ' => ['Algeria',              'countries.dz'],
                'MA' => ['Morocco',              'countries.ma'],
                'SD' => ['Sudan',                'countries.sd'],
                'TR' => ['Turkey',               'countries.tr'],
                'US' => ['United States',        'countries.us'],
                'GB' => ['United Kingdom',       'countries.gb'],
                'XX' => ['Other country',        'countries.other'],
            ],
            'sector' => [
                'education'  => ['Education',                  'group.education'],
                'industrial' => ['Industrial & Manufacturing', 'consultation.sector_industrial'],
                'ai'         => ['AI, Cyber & Cloud',          'consultation.sector_ai'],
                'agritech'   => ['AgriTech',                   'consultation.sector_agritech'],
                'multiple'   => ['Multiple sectors',           'consultation.sector_multiple'],
                'other'      => ['Other',                      'contact.other'],
            ],
            'model' => [
                'oem'           => ['OEM & White-Label',          'consultation.model_oem'],
                'jv'            => ['Joint Venture',              'consultation.model_jv'],
                'tech'          => ['Technology Integration',     'consultation.model_tech'],
                'institutional' => ['Institutional & Government', 'consultation.model_institutional'],
                'unsure'        => ['Not sure yet',               'consultation.model_unsure'],
            ],
            'scale' => [
                'under_100k'  => ['Under $100K',   'consultation.scale_under_100k'],
                '100k_500k'   => ['$100K – $500K', 'consultation.scale_100k_500k'],
                '500k_1m'     => ['$500K – $1M',   'consultation.scale_500k_1m'],
                'over_1m'     => ['Over $1M',      'consultation.scale_over_1m'],
                'exploratory' => ['Exploratory',   'consultation.scale_exploratory'],
            ],
            'timeline' => [
                'immediate' => ['Immediate',    'consultation.time_immediate'],
                '1_3'       => ['1 – 3 months', 'consultation.time_1_3'],
                '3_6'       => ['3 – 6 months', 'consultation.time_3_6'],
                '6_plus'    => ['6+ months',    'consultation.time_6_plus'],
                'flexible'  => ['Flexible',     'consultation.time_flexible'],
            ],
            'inquiry_subject' => [
                'general'      => ['General Question',         'inquiry.general_question'],
                'product-info' => ['Product Information',      'inquiry.product_information'],
                'pricing'      => ['Pricing & Availability',   'inquiry.pricing_availability'],
                'specs'        => ['Technical Specifications', 'inquiry.technical_specifications'],
                'support'      => ['Technical Support',        'contact.technical_support'],
                'media'        => ['Media Inquiry',            'inquiry.media_inquiry'],
                'careers'      => ['Careers',                  'contact.careers'],
                'other'        => ['Other',                    'contact.other'],
            ],
            'contact_subject' => [
                'sales'       => ['Product Sales & Pricing',       'contact.product_sales_pricing'],
                'support'     => ['Technical Support',             'contact.technical_support'],
                'partnership' => ['Partnership Inquiry',           'contact.partnership_inquiry'],
                'training'    => ['Training & Education Programs', 'contact.training_programs'],
                'custom'      => ['Custom / OEM Order',            'contact.custom_oem_order'],
                'media'       => ['Media Inquiry',                 'inquiry.media_inquiry'],
                'careers'     => ['Careers',                       'contact.careers'],
                'other'       => ['Other',                         'contact.other'],
            ],
        ];
    }
    return $lists[$list] ?? [];
}

/** The English label of a stored option value; the value itself when unknown. */
function formOptionLabel(string $list, ?string $value): string
{
    $value = (string)$value;
    return formOptions($list)[$value][0] ?? $value;
}

/** <option> tags for one list, translated, with $selected marked. */
function formOptionTags(string $list, string $selected = ''): string
{
    $html = '';
    foreach (formOptions($list) as $value => $option) {
        $html .= '<option value="' . e((string)$value) . '"' . ((string)$value === $selected ? ' selected' : '') . '>'
               . t($option[1]) . '</option>';
    }
    return $html;
}

/* ── spam traps ────────────────────────────────────────────────────────── */

function formSecret(): string
{
    return hash('sha256', __DIR__ . '|' . DB_NAME . '|' . DB_USER . '|' . DB_PASS);
}

/** A timestamp signed by this server, issued when the form is rendered. */
function formStamp(): string
{
    $time = (string)time();
    return $time . '.' . substr(hash_hmac('sha256', $time, formSecret()), 0, 24);
}

/** Seconds since the stamp was issued; null when it is missing or forged. */
function formStampAge(string $stamp): ?int
{
    if (!preg_match('/^(\d{9,11})\.([a-f0-9]{24})$/', $stamp, $m)) {
        return null;
    }
    if (!hash_equals(substr(hash_hmac('sha256', $m[1], formSecret()), 0, 24), $m[2])) {
        return null;
    }
    return time() - (int)$m[1];
}

/** The hidden fields every public form carries. */
function formTrapFields(): string
{
    return '<div class="form-hp" aria-hidden="true"><label>Leave this field empty'
         . '<input type="text" name="iso_hp" value="" tabindex="-1" autocomplete="off"></label></div>'
         . '<input type="hidden" name="iso_ts" value="' . e(formStamp()) . '">';
}

/**
 * '' for a submission that looks human, 'bot' when the hidden field was filled
 * in, 'retry' when the stamp is missing, forged, under two seconds old or
 * more than a day old (the visitor is asked to send the form again).
 */
function formTrapVerdict(array $post): string
{
    if (trim((string)($post['iso_hp'] ?? '')) !== '') {
        return 'bot';
    }
    $age = formStampAge((string)($post['iso_ts'] ?? ''));
    if ($age === null || $age < 2 || $age > 86400) {
        return 'retry';
    }
    return '';
}

/* ── reading fields ────────────────────────────────────────────────────── */

/** One line of text: tags stripped, whitespace collapsed, cut to $max characters. */
function formText(array $post, string $field, int $max): string
{
    $value = is_string($post[$field] ?? null) ? $post[$field] : '';
    $value = trim((string)preg_replace('/\s+/u', ' ', strip_tags($value)));
    return mb_substr($value, 0, $max, 'UTF-8');
}

/** A paragraph field: tags stripped, line breaks kept, cut to $max characters. */
function formLongText(array $post, string $field, int $max): string
{
    $value = is_string($post[$field] ?? null) ? $post[$field] : '';
    $value = trim(str_replace(["\r\n", "\r"], "\n", strip_tags($value)));
    return mb_substr($value, 0, $max, 'UTF-8');
}

/** A value that must be one of a list's options, else ''. */
function formChoice(array $post, string $field, string $list): string
{
    $value = is_string($post[$field] ?? null) ? $post[$field] : '';
    return isset(formOptions($list)[$value]) ? $value : '';
}

/** A phone number with Arabic-Indic digits turned into 0-9; '' stays ''. */
function formPhone(array $post, string $field): string
{
    $value = formText($post, $field, 40);
    return strtr($value, [
        '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
    ]);
}

function formPhoneLooksValid(string $phone): bool
{
    return (bool)preg_match('/^\+?[0-9][0-9()\-.\s]{5,24}$/', $phone);
}

/** The reference shown to the visitor and quoted in follow-ups: CN-00042, MSG-00017. */
function formReference(string $prefix, int $id): string
{
    return $prefix . '-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT);
}

/* ── consultation requests ─────────────────────────────────────────────── */

function ensureConsultationRequestsTable(PDO $db): void
{
    static $ready = false;
    if ($ready) return;

    $db->exec(
        "CREATE TABLE IF NOT EXISTS consultation_requests (
            id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
            full_name         VARCHAR(255) NOT NULL,
            job_title         VARCHAR(255) DEFAULT NULL,
            organization      VARCHAR(255) NOT NULL,
            org_type          VARCHAR(40)  DEFAULT NULL,
            country           VARCHAR(40)  NOT NULL,
            email             VARCHAR(255) NOT NULL,
            phone             VARCHAR(100) DEFAULT NULL,
            sector            VARCHAR(40)  NOT NULL,
            partnership_model VARCHAR(40)  DEFAULT NULL,
            project_scale     VARCHAR(40)  DEFAULT NULL,
            timeline          VARCHAR(40)  DEFAULT NULL,
            details           TEXT NOT NULL,
            lang              CHAR(2) NOT NULL DEFAULT 'en',
            status            ENUM('new','in_review','answered','closed') NOT NULL DEFAULT 'new',
            created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_consultation_status (status),
            KEY idx_consultation_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $ready = true;
}

/** Stores a consultation request and returns its id. */
function saveConsultationRequest(array $data): int
{
    $db = getDB();
    ensureConsultationRequestsTable($db);

    $stmt = $db->prepare(
        'INSERT INTO consultation_requests
            (full_name, job_title, organization, org_type, country, email, phone,
             sector, partnership_model, project_scale, timeline, details, lang)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)'
    );
    $stmt->execute([
        $data['name'],
        $data['title'] !== '' ? $data['title'] : null,
        $data['organization'],
        $data['org_type'] !== '' ? $data['org_type'] : null,
        $data['country'],
        $data['email'],
        $data['phone'] !== '' ? $data['phone'] : null,
        $data['sector'],
        $data['model'] !== '' ? $data['model'] : null,
        $data['scale'] !== '' ? $data['scale'] : null,
        $data['timeline'] !== '' ? $data['timeline'] : null,
        $data['details'],
        $data['lang'] ?? 'en',
    ]);
    return (int)$db->lastInsertId();
}

function consultationDefaults(): array
{
    return [
        'name' => '', 'title' => '', 'organization' => '', 'org_type' => '', 'country' => '',
        'email' => '', 'phone' => '', 'sector' => '', 'model' => '', 'scale' => '',
        'timeline' => '', 'details' => '',
    ];
}

/**
 * Handles the consultation form.
 * Returns ['saved_id' => int, 'spam' => bool, 'errors' => [field => message], 'values' => [...]].
 */
function processConsultationForm(): array
{
    $state = ['saved_id' => 0, 'spam' => false, 'errors' => [], 'values' => consultationDefaults()];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        // a link can preselect the sector: consultation.php?sector=education
        $state['values']['sector'] = formChoice($_GET, 'sector', 'sector');
        return $state;
    }

    $v = &$state['values'];
    $v['name']         = formText($_POST, 'name', 150);
    $v['title']        = formText($_POST, 'title', 150);
    $v['organization'] = formText($_POST, 'organization', 200);
    $v['org_type']     = formChoice($_POST, 'org_type', 'org_type');
    $v['country']      = formChoice($_POST, 'country', 'country');
    $v['email']        = formText($_POST, 'email', 190);
    $v['phone']        = formPhone($_POST, 'phone');
    $v['sector']       = formChoice($_POST, 'sector', 'sector');
    $v['model']        = formChoice($_POST, 'model', 'model');
    $v['scale']        = formChoice($_POST, 'scale', 'scale');
    $v['timeline']     = formChoice($_POST, 'timeline', 'timeline');
    $v['details']      = formLongText($_POST, 'details', 5000);

    $verdict = formTrapVerdict($_POST);
    if ($verdict === 'bot') {
        $state['spam'] = true;
        return $state;
    }

    $e = &$state['errors'];
    if ($v['name'] === '') {
        $e['name'] = t('common.err_full_name');
    }
    if ($v['organization'] === '') {
        $e['organization'] = t('common.err_organization');
    }
    if ($v['country'] === '') {
        $e['country'] = t('common.err_country');
    }
    if ($v['email'] === '' || !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
        $e['email'] = t('common.err_email');
    }
    if ($v['phone'] !== '' && !formPhoneLooksValid($v['phone'])) {
        $e['phone'] = t('common.err_phone');
    }
    if ($v['sector'] === '') {
        $e['sector'] = t('common.err_sector');
    }
    if ($v['details'] === '') {
        $e['details'] = t('common.err_details');
    }
    if (!$e && $verdict === 'retry') {
        $e['form'] = t('common.err_resubmit');
    }
    if ($e) {
        return $state;
    }

    try {
        $state['saved_id'] = saveConsultationRequest($v + ['lang' => current_lang()]);
    } catch (Throwable $ex) {
        error_log('[ISO CITY consultation] ' . $ex->getMessage());
        $e['form'] = t('common.err_save');
    }
    return $state;
}

/* ── messages: the contact page and the general inquiry page ───────────── */

function messageDefaults(): array
{
    return ['name' => '', 'organization' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];
}

/**
 * Handles a message form. $source is 'contact' or 'general-inquiry' and
 * $subjectList names the option list its subject select uses.
 * Returns ['saved_id' => int, 'spam' => bool, 'errors' => [field => message], 'values' => [...]].
 */
function processMessageForm(string $source, string $subjectList): array
{
    $state = ['saved_id' => 0, 'spam' => false, 'errors' => [], 'values' => messageDefaults()];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return $state;
    }

    $v = &$state['values'];
    $v['name']         = formText($_POST, 'name', 150);
    $v['organization'] = formText($_POST, 'organization', 200);
    $v['email']        = formText($_POST, 'email', 190);
    $v['phone']        = formPhone($_POST, 'phone');
    $v['subject']      = formChoice($_POST, 'subject', $subjectList);
    $v['message']      = formLongText($_POST, 'message', 5000);

    $verdict = formTrapVerdict($_POST);
    if ($verdict === 'bot') {
        $state['spam'] = true;
        return $state;
    }

    $e = &$state['errors'];
    if ($v['name'] === '') {
        $e['name'] = t('common.err_full_name');
    }
    if ($v['email'] === '' || !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
        $e['email'] = t('common.err_email');
    }
    if ($v['phone'] !== '' && !formPhoneLooksValid($v['phone'])) {
        $e['phone'] = t('common.err_phone');
    }
    if ($v['subject'] === '') {
        $e['subject'] = t('common.err_subject');
    }
    if ($v['message'] === '') {
        $e['message'] = t('common.err_message_text');
    }
    if (!$e && $verdict === 'retry') {
        $e['form'] = t('common.err_resubmit');
    }
    if ($e) {
        return $state;
    }

    try {
        $state['saved_id'] = saveContactMessage([
            'name'         => $v['name'],
            'email'        => $v['email'],
            'phone'        => $v['phone'] !== '' ? $v['phone'] : null,
            'organization' => $v['organization'] !== '' ? $v['organization'] : null,
            'subject'      => formOptionLabel($subjectList, $v['subject']),
            'message'      => $v['message'],
            'source'       => $source,
            'lang'         => current_lang(),
        ]);
    } catch (Throwable $ex) {
        error_log('[ISO CITY message] ' . $ex->getMessage());
        $e['form'] = t('common.err_save');
    }
    return $state;
}
