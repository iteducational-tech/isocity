<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$detail_page = [
    'page_title'    => t('minipcs.page_title'),
    'source_page'   => 'mini-pcs-details.php',
    'reference'     => 'MINI-PCS-LINE',
    'category'      => t('home.mini_pcs'),
    'db_categories' => ['mini-pcs'],
    'eyebrow'       => t('minipcs.eyebrow'),
    'title'         => t('minipcs.title'),
    'summary'       => t('minipcs.summary'),
    'info_title'    => t('minipcs.info_title'),
    'description'   => t('minipcs.description'),
    'gallery'       => [
        'uploads/products/img_6b33548f317ee5.05176198.png',
        'uploads/products/img_6b33548f317ee5.05176198.png',
        'uploads/products/img_6b33548f317ee5.05176198.png',
        'assets/cpu.jpg',
    ],
    'highlights'    => [
        t('minipcs.highlights_1'),
        t('minipcs.highlights_2'),
        t('minipcs.highlights_3'),
    ],
    'specs_title'   => t('minipcs.specs_title'),
    'specs_intro'   => t('minipcs.specs_intro'),
    'specs'         => [
        [t('minipcs.specs_1_label'), t('minipcs.specs_1_value')],
        [t('minipcs.specs_2_label'), t('minipcs.specs_2_value')],
        [t('minipcs.specs_3_label'), t('minipcs.specs_3_value')],
        [t('minipcs.specs_4_label'), t('minipcs.specs_4_value')],
    ],
    'request_title' => t('minipcs.request_title'),
    'request_intro' => t('minipcs.request_intro'),
    'request_points'=> [
        t('minipcs.request_points_1'),
        t('minipcs.request_points_2'),
        t('minipcs.request_points_3'),
    ],
];

include __DIR__ . '/includes/category-detail-template.php';