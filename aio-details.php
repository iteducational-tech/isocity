<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$detail_page = [
    'page_title'    => t('aio.page_title'),
    'source_page'   => 'aio-details.php',
    'reference'     => 'AIO-LINE',
    'category'      => t('aio.category'),
    'db_categories' => ['desktop-aio'],
    'eyebrow'       => t('aio.eyebrow'),
    'title'         => t('aio.title'),
    'summary'       => t('aio.summary'),
    'info_title'    => t('aio.info_title'),
    'description'   => t('aio.description'),
    'gallery'       => [
        'assets/thumbs/aio-desk.jpg',
        'assets/cpu.jpg',
    ],
    'highlights'    => [
        t('aio.highlights_1'),
        t('aio.highlights_2'),
        t('aio.highlights_3'),
    ],
    'specs_title'   => t('aio.specs_title'),
    'specs_intro'   => t('aio.specs_intro'),
    'specs'         => [
        [t('minipcs.specs_1_label'), t('aio.specs_1_value')],
        [t('minipcs.specs_2_label'), t('aio.specs_2_value')],
        [t('aio.specs_3_label'), t('aio.specs_3_value')],
        [t('minipcs.specs_4_label'), t('aio.specs_4_value')],
    ],
    'request_title' => t('aio.request_title'),
    'request_intro' => t('aio.request_intro'),
    'request_points'=> [
        t('aio.request_points_1'),
        t('aio.request_points_2'),
        t('tablets.request_points_3'),
    ],
];

include __DIR__ . '/includes/category-detail-template.php';
