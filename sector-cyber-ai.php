<?php
/** The Group > Cyber & AI Sector */
require_once __DIR__ . '/app/helpers/i18n.php';

$sector = [
    'page_title'       => t('scyber.page_title'),
    'meta_description' => t('scyber.meta_description'),
    'title'            => t('scyber.title'),
    'tagline'          => t('scyber.tagline'),
    'intro'            => t('scyber.intro'),
    'consult_sector'   => 'ai',
    'stats' => [
        [t('scyber.stat_1_value'), t('scyber.stat_1_label')],
        [t('scyber.stat_2_value'), t('scyber.stat_2_label')],
        [t('scyber.stat_3_value'), t('scyber.stat_3_label')],
        [t('scyber.stat_4_value'), t('scyber.stat_4_label')],
    ],
    'sections' => [
        [
            'type' => 'table', 'id' => 'entities',
            'title' => t('scyber.entities_title'), 'intro' => t('scyber.entities_intro'),
            'columns' => [t('sector.col_entity'), t('sector.col_role'), t('sector.col_context')],
            'rows' => [
                [t('scyber.entity_1_name'), t('scyber.entity_1_role'), t('scyber.entity_1_meta')],
                [t('scyber.entity_2_name'), t('scyber.entity_2_role'), t('scyber.entity_2_meta')],
                [t('scyber.entity_3_name'), t('scyber.entity_3_role'), t('scyber.entity_3_meta')],
            ],
        ],
        [
            'type' => 'cards', 'id' => 'silver-wolf',
            'title' => t('scyber.services_title'), 'intro' => t('scyber.services_intro'),
            'items' => [
                [t('scyber.service_1_title'), t('scyber.service_1_text')],
                [t('scyber.service_2_title'), t('scyber.service_2_text')],
                [t('scyber.service_3_title'), t('scyber.service_3_text')],
                [t('scyber.service_4_title'), t('scyber.service_4_text')],
            ],
        ],
        [
            'type' => 'groups', 'id' => 'capabilities',
            'title' => t('scyber.caps_title'), 'intro' => t('scyber.caps_intro'),
            'groups' => [
                [t('scyber.cap_1_title'), [t('scyber.cap_1_item_1'), t('scyber.cap_1_item_2'), t('scyber.cap_1_item_3')]],
                [t('scyber.cap_2_title'), [t('scyber.cap_2_item_1'), t('scyber.cap_2_item_2'), t('scyber.cap_2_item_3')]],
                [t('scyber.cap_3_title'), [t('scyber.cap_3_item_1'), t('scyber.cap_3_item_2'), t('scyber.cap_3_item_3')]],
            ],
        ],
        [
            'type' => 'cards', 'id' => 'with-iso-city', 'numbered' => true,
            'title' => t('scyber.bridge_title'), 'intro' => t('scyber.bridge_intro'),
            'items' => [
                [t('scyber.bridge_1_title'), t('scyber.bridge_1_text')],
                [t('scyber.bridge_2_title'), t('scyber.bridge_2_text')],
                [t('scyber.bridge_3_title'), t('scyber.bridge_3_text')],
            ],
        ],
    ],
    'related' => [
        [t('solutions.ai_cyber_cloud_solutions'), 'ai-solutions.php'],
        [t('group.how_value_is_created'), 'value-creation.php'],
    ],
    'cta_title' => t('scyber.cta_title'),
    'cta_text'  => t('scyber.cta_text'),
];

include __DIR__ . '/includes/sector-template.php';
