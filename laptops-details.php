<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$detail_page = [
    'page_title'    => t('laptops.page_title'),
    'source_page'   => 'laptops-details.php',
    'reference'     => 'LAPTOPS-LINE',
    'category'      => t('home.laptops'),
    'db_categories' => ['laptops'],
    'eyebrow'       => t('laptops.eyebrow'),
    'title'         => t('laptops.title'),
    'summary'       => t('laptops.summary'),
    'info_title'    => t('laptops.info_title'),
    'description'   => t('laptops.description'),
    'gallery'       => [
        'uploads/categories/img_6b336e45864a32.40676773.png',
        'assets/laptop/laptops_2.jpeg',
        'assets/laptop/WhatsApp Image 2026-04-23 at 5.46.55 PM (2).jpeg',
        'assets/laptop/WhatsApp Image 2026-04-24 at 3.23.30 PM.jpeg',
    ],
    'highlights'    => [
        t('laptops.highlights_1'),
        t('laptops.highlights_2'),
        t('laptops.highlights_3'),
    ],
    'specs_title'   => t('laptops.specs_title'),
    'specs_intro'   => t('laptops.specs_intro'),
    'specs'         => [
        [t('laptops.specs_1_label'), t('laptops.specs_1_value')],
        [t('laptops.specs_2_label'), t('laptops.specs_2_value')],
        [t('laptops.specs_3_label'), t('laptops.specs_3_value')],
        [t('laptops.specs_4_label'), t('laptops.specs_4_value')],
    ],
    'request_title' => t('laptops.request_title'),
    'request_intro' => t('laptops.request_intro'),
    'request_points'=> [
        t('laptops.request_points_1'),
        t('laptops.request_points_2'),
        t('laptops.request_points_3'),
    ],
];

include __DIR__ . '/includes/category-detail-template.php';