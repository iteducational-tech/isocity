<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$detail_page = [
    'page_title'    => t('screens.page_title'),
    'source_page'   => 'screens-details.php',
    'reference'     => 'SCREENS-MONITORS-LINE',
    'category'      => t('screens.category'),
    'db_categories' => ['edu-screens', 'monitors'],
    'eyebrow'       => t('screens.eyebrow'),
    'title'         => t('screens.title'),
    'summary'       => t('screens.summary'),
    'info_title'    => t('screens.info_title'),
    'description'   => t('screens.description'),
    'gallery'       => [
        'assets/edu__screen/edu_screens.png',
        'assets/edu__screen/WhatsApp Image 2026-04-23 at 5.46.55 PM.jpeg',
        'assets/monitor/WhatsApp Image 2026-04-23 at 5.46.54 PM (2).jpeg',
        'assets/monitor/WhatsApp Image 2026-04-24 at 3.23.30 PM (1).jpeg',
    ],
    'highlights'    => [
        t('screens.highlights_1'),
        t('screens.highlights_2'),
        t('screens.highlights_3'),
    ],
    'specs_title'   => t('screens.specs_title'),
    'specs_intro'   => t('screens.specs_intro'),
    'specs'         => [
        [t('screens.specs_1_label'), t('screens.specs_1_value')],
        [t('screens.specs_2_label'), t('screens.specs_2_value')],
        [t('screens.specs_3_label'), t('screens.specs_3_value')],
        [t('screens.specs_4_label'), t('screens.specs_4_value')],
    ],
    'request_title' => t('screens.request_title'),
    'request_intro' => t('screens.request_intro'),
    'request_points'=> [
        t('screens.request_points_1'),
        t('screens.request_points_2'),
        t('screens.request_points_3'),
    ],
];

include __DIR__ . '/includes/category-detail-template.php';