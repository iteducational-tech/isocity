<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$detail_page = [
    'page_title'    => t('tablets.page_title'),
    'source_page'   => 'tablets-details.php',
    'reference'     => 'TABLETS-LINE',
    'category'      => t('home.tablets'),
    'db_categories' => ['tablets'],
    'eyebrow'       => t('tablets.eyebrow'),
    'title'         => t('tablets.title'),
    'summary'       => t('tablets.summary'),
    'info_title'    => t('tablets.info_title'),
    'description'   => t('tablets.description'),
    'gallery'       => [
        'assets/tablet/tablets.png',
        'assets/tablet/WhatsApp Image 2026-04-24 at 3.23.28 PM (1).jpeg',
        'assets/tablet/WhatsApp Image 2026-04-24 at 3.23.29 PM (1).jpeg',
        'assets/tablet/WhatsApp Image 2026-04-24 at 3.23.29 PM (2).jpeg',
    ],
    'highlights'    => [
        t('tablets.highlights_1'),
        t('tablets.highlights_2'),
        t('tablets.highlights_3'),
    ],
    'specs_title'   => t('tablets.specs_title'),
    'specs_intro'   => t('tablets.specs_intro'),
    'specs'         => [
        [t('tablets.specs_1_label'), t('tablets.specs_1_value')],
        [t('tablets.specs_2_label'), t('tablets.specs_2_value')],
        [t('tablets.specs_3_label'), t('tablets.specs_3_value')],
        [t('tablets.specs_4_label'), t('tablets.specs_4_value')],
    ],
    'request_title' => t('tablets.request_title'),
    'request_intro' => t('tablets.request_intro'),
    'request_points'=> [
        t('tablets.request_points_1'),
        t('tablets.request_points_2'),
        t('tablets.request_points_3'),
    ],
];

include __DIR__ . '/includes/category-detail-template.php';