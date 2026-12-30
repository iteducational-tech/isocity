<?php
/** The Group > Industrial Sector */
require_once __DIR__ . '/app/helpers/i18n.php';

$sector = [
    'page_title'       => t('sind.page_title'),
    'meta_description' => t('sind.meta_description'),
    'title'            => t('sind.title'),
    'tagline'          => t('sind.tagline'),
    'intro'            => t('sind.intro'),
    'consult_sector'   => 'industrial',
    'stats' => [
        [t('sind.stat_1_value'), t('sind.stat_1_label')],
        [t('sind.stat_2_value'), t('sind.stat_2_label')],
        [t('sind.stat_3_value'), t('sind.stat_3_label')],
        [t('sind.stat_4_value'), t('sind.stat_4_label')],
    ],
    'sections' => [
        [
            'type' => 'table', 'id' => 'entities',
            'title' => t('sind.entities_title'), 'intro' => t('sind.entities_intro'),
            'columns' => [t('sector.col_entity'), t('sector.col_role'), t('sector.col_status')],
            'rows' => [
                [t('sind.entity_1_name'), t('sind.entity_1_role'), t('sind.entity_1_status')],
                [t('sind.entity_2_name'), t('sind.entity_2_role'), t('sind.entity_2_status')],
                [t('sind.entity_3_name'), t('sind.entity_3_role'), t('sind.entity_3_status')],
                [t('sind.entity_4_name'), t('sind.entity_4_role'), t('sind.entity_4_status')],
                [t('sind.entity_5_name'), t('sind.entity_5_role'), t('sind.entity_5_status')],
                [t('sind.entity_6_name'), t('sind.entity_6_role'), t('sind.entity_6_status')],
                [t('sind.entity_7_name'), t('sind.entity_7_role'), t('sind.entity_7_status')],
            ],
        ],
        [
            'type' => 'cards', 'id' => 'capabilities',
            'title' => t('sind.caps_title'), 'intro' => t('sind.caps_intro'),
            'items' => [
                [t('sind.cap_1_title'), t('sind.cap_1_text')],
                [t('sind.cap_2_title'), t('sind.cap_2_text')],
                [t('sind.cap_3_title'), t('sind.cap_3_text')],
                [t('sind.cap_4_title'), t('sind.cap_4_text')],
                [t('sind.cap_5_title'), t('sind.cap_5_text')],
            ],
        ],
        ['type' => 'capacity', 'id' => 'capacity'],
        [
            'type' => 'facts', 'id' => 'facility',
            'title' => t('sind.facility_title'), 'intro' => t('sind.facility_intro'),
            'facts' => [
                [t('sind.fact_1_value'), t('sind.fact_1_label')],
                [t('sind.fact_2_value'), t('sind.fact_2_label')],
                [t('sind.fact_3_value'), t('sind.fact_3_label')],
                [t('sind.fact_4_value'), t('sind.fact_4_label')],
            ],
        ],
    ],
    'related' => [
        [t('solutions.industrial_manufacturing_solutions'), 'industrial-solutions.php'],
        [t('product.products'), 'products.php'],
        [t('solutions.agritech_smart_farming_solutions'), 'agritech-solutions.php'],
        [t('header.partnerships'), 'partnerships.php'],
    ],
    'cta_title' => t('sind.cta_title'),
    'cta_text'  => t('sind.cta_text'),
];

include __DIR__ . '/includes/sector-template.php';
