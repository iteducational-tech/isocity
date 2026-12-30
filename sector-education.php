<?php
/** The Group > Education Sector */
require_once __DIR__ . '/app/helpers/i18n.php';

$sector = [
    'page_title'       => t('sedu.page_title'),
    'meta_description' => t('sedu.meta_description'),
    'title'            => t('sedu.title'),
    'tagline'          => t('sedu.tagline'),
    'intro'            => t('sedu.intro'),
    'consult_sector'   => 'education',
    'stats' => [
        [t('sedu.stat_1_value'), t('sedu.stat_1_label')],
        [t('sedu.stat_2_value'), t('sedu.stat_2_label')],
        [t('sedu.stat_3_value'), t('sedu.stat_3_label')],
        [t('sedu.stat_4_value'), t('sedu.stat_4_label')],
    ],
    'sections' => [
        [
            'type' => 'table', 'id' => 'entities',
            'title' => t('sedu.entities_title'), 'intro' => t('sedu.entities_intro'),
            'columns' => [t('sector.col_entity'), t('sector.col_role'), t('sector.col_geography')],
            'rows' => [
                [t('sedu.entity_1_name'), t('sedu.entity_1_role'), t('sedu.entity_1_geo')],
                [t('sedu.entity_2_name'), t('sedu.entity_2_role'), t('sedu.entity_2_geo')],
                [t('sedu.entity_3_name'), t('sedu.entity_3_role'), t('sedu.entity_3_geo')],
                [t('sedu.entity_4_name'), t('sedu.entity_4_role'), t('sedu.entity_4_geo')],
                [t('sedu.entity_5_name'), t('sedu.entity_5_role'), t('sedu.entity_5_geo')],
            ],
        ],
        [
            'type' => 'cards', 'id' => 'partnerships',
            'title' => t('sedu.partners_title'), 'intro' => t('sedu.partners_intro'),
            'items' => [
                [t('sedu.partner_1_name'), t('sedu.partner_1_text')],
                [t('sedu.partner_2_name'), t('sedu.partner_2_text')],
                [t('sedu.partner_3_name'), t('sedu.partner_3_text')],
            ],
        ],
        [
            'type' => 'cards', 'id' => 'with-iso-city', 'numbered' => true,
            'title' => t('sedu.bridge_title'), 'intro' => t('sedu.bridge_intro'),
            'items' => [
                [t('sedu.bridge_1_title'), t('sedu.bridge_1_text')],
                [t('sedu.bridge_2_title'), t('sedu.bridge_2_text')],
                [t('sedu.bridge_3_title'), t('sedu.bridge_3_text')],
                [t('sedu.bridge_4_title'), t('sedu.bridge_4_text')],
            ],
        ],
    ],
    'related' => [
        [t('solutions.educational_technology_solutions'), 'education-solutions.php'],
        [t('capacity.cat_tablets'), 'tablets-details.php'],
        [t('capacity.cat_screens'), 'screens-details.php'],
        [t('capacity.cat_kits'), 'education-details.php'],
    ],
    'cta_title' => t('sedu.cta_title'),
    'cta_text'  => t('sedu.cta_text'),
];

include __DIR__ . '/includes/sector-template.php';
