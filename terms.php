<?php
/** Terms of Use — the conditions for using this website. */
require_once __DIR__ . '/app/helpers/i18n.php';

$legal = [
    'page_title'       => t('terms.page_title'),
    'meta_description' => t('terms.meta_description'),
    'title'            => t('terms.title'),
    'intro'            => t('terms.intro'),
    'updated'          => '2026-11-27',
    'sections' => [
        [t('terms.s1_title'), [t('terms.s1_text')]],
        [t('terms.s2_title'), [t('terms.s2_text')]],
        [t('terms.s3_title'), [t('terms.s3_text')]],
        [t('terms.s4_title'), [t('terms.s4_text')]],
        [t('terms.s5_title'), [t('terms.s5_text')]],
        [t('terms.s6_title'), [t('terms.s6_text')]],
        [t('terms.s7_title'), [t('terms.s7_text')]],
        [t('terms.contact_title'), [t('terms.contact_text')]],
    ],
];

include __DIR__ . '/includes/legal-template.php';
