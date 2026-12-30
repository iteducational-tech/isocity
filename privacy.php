<?php
/** Privacy Policy — describes what the site's forms, cookie and embedded services really do. */
require_once __DIR__ . '/app/helpers/i18n.php';

$legal = [
    'page_title'       => t('privacy.page_title'),
    'meta_description' => t('privacy.meta_description'),
    'title'            => t('privacy.title'),
    'intro'            => t('privacy.intro'),
    'updated'          => '2026-11-27',
    'sections' => [
        [t('privacy.s1_title'), [t('privacy.s1_text'), t('privacy.s1_list'), t('privacy.s1_extra')]],
        [t('privacy.s2_title'), [t('privacy.s2_text')]],
        [t('privacy.s3_title'), [t('privacy.s3_text')]],
        [t('privacy.s4_title'), [t('privacy.s4_text')]],
        [t('privacy.s5_title'), [t('privacy.s5_text')]],
        [t('privacy.s6_title'), [t('privacy.s6_text')]],
        [t('privacy.s7_title'), [t('privacy.s7_text')]],
        [t('privacy.s8_title'), [t('privacy.s8_text')]],
        [t('privacy.contact_title'), [t('privacy.contact_text')]],
    ],
];

include __DIR__ . '/includes/legal-template.php';
