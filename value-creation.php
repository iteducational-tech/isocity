<?php
/** The Group > How Value Is Created */
require_once __DIR__ . '/app/helpers/i18n.php';

$sector = [
    'page_title'       => t('value.page_title'),
    'meta_description' => t('value.meta_description'),
    'title'            => t('value.title'),
    'tagline'          => t('value.tagline'),
    'intro'            => t('value.intro'),
    'consult_sector'   => 'multiple',
    'stats' => [
        ['15+',  t('group.entities_across_the_group')],
        ['3',    t('group.integrated_sectors')],
        ['4',    t('group.regional_markets')],
        ['5',    t('group.schools_in_network')],
    ],
    'sections' => [
        [
            'type' => 'cards', 'id' => 'model',
            'title' => t('value.model_title'), 'intro' => t('value.model_intro'),
            'items' => [
                [t('value.pillar_1_title'), t('value.pillar_1_text')],
                [t('value.pillar_2_title'), t('value.pillar_2_text')],
                [t('value.pillar_3_title'), t('value.pillar_3_text')],
            ],
        ],
        [
            'type' => 'steps', 'id' => 'school-district',
            'title' => t('value.steps_title'), 'intro' => t('value.steps_intro'),
            'steps' => [
                [t('value.step_1_entity'), t('value.step_1_text')],
                [t('value.step_2_entity'), t('value.step_2_text')],
                [t('value.step_3_entity'), t('value.step_3_text')],
                [t('value.step_4_entity'), t('value.step_4_text')],
                [t('value.step_5_entity'), t('value.step_5_text')],
                [t('value.step_6_entity'), t('value.step_6_text')],
            ],
        ],
        [
            'type' => 'cards', 'id' => 'one-engagement', 'numbered' => true,
            'title' => t('value.why_title'), 'intro' => t('value.why_intro'),
            'items' => [
                [t('value.why_1_title'), t('value.why_1_text')],
                [t('value.why_2_title'), t('value.why_2_text')],
                [t('value.why_3_title'), t('value.why_3_text')],
            ],
        ],
        [
            'type' => 'scenarios', 'id' => 'operating-models',
            'title' => t('value.scenarios_title'), 'intro' => t('value.scenarios_intro'),
            'items' => [
                [t('value.scenario_1_title'), t('value.scenario_1_text'),
                 [t('value.scenario_1_part_1'), t('value.scenario_1_part_2'), t('value.scenario_1_part_3'), t('value.scenario_1_part_4')]],
                [t('value.scenario_2_title'), t('value.scenario_2_text'),
                 [t('value.scenario_2_part_1'), t('value.scenario_2_part_2'), t('value.scenario_2_part_3'), t('value.scenario_2_part_4')]],
                [t('value.scenario_3_title'), t('value.scenario_3_text'),
                 [t('value.scenario_3_part_1'), t('value.scenario_3_part_2'), t('value.scenario_3_part_3'), t('value.scenario_3_part_4')]],
            ],
            'note' => t('value.note'),
        ],
    ],
    'related' => [
        [t('solutions.educational_technology_solutions'), 'education-solutions.php'],
        [t('solutions.industrial_manufacturing_solutions'), 'industrial-solutions.php'],
        [t('solutions.ai_cyber_cloud_solutions'), 'ai-solutions.php'],
        [t('solutions.agritech_smart_farming_solutions'), 'agritech-solutions.php'],
    ],
    'cta_title' => t('value.cta_title'),
    'cta_text'  => t('value.cta_text'),
];

include __DIR__ . '/includes/sector-template.php';
