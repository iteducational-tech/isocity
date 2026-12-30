<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$detail_page = [
    'page_title'    => t('edukits.page_title'),
    'source_page'   => 'education-details.php',
    'reference'     => 'EDUCATION-KITS-LINE',
    'category'      => t('products.education_products'),
    'db_categories' => ['education-products'],
    'eyebrow'       => t('edukits.eyebrow'),
    'title'         => t('edukits.title'),
    'summary'       => t('edukits.summary'),
    'info_title'    => t('edukits.info_title'),
    'description'   => t('edukits.description'),
    'gallery'       => [
        'assets/thumbs/education-programming.jpg',
        'assets/thumbs/education-aiot.jpg',
    ],
    'highlights'    => [
        t('edukits.highlights_1'),
        t('edukits.highlights_2'),
        t('edukits.highlights_3'),
    ],
    'specs_title'   => t('edukits.specs_title'),
    'specs_intro'   => t('edukits.specs_intro'),
    'specs'         => [
        [t('edukits.specs_1_label'), t('edukits.specs_1_value')],
        [t('edukits.specs_2_label'), t('edukits.specs_2_value')],
        [t('products.aiot_smart_home_kit'), t('edukits.specs_3_value')],
        [t('edukits.specs_4_label'), t('edukits.specs_4_value')],
    ],
    'request_title' => t('edukits.request_title'),
    'request_intro' => t('edukits.request_intro'),
    'request_points'=> [
        t('edukits.request_points_1'),
        t('edukits.request_points_2'),
        t('edukits.request_points_3'),
    ],
];

include __DIR__ . '/includes/category-detail-template.php';
