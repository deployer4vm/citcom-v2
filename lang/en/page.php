<?php

return [
    'name' => 'Page',

    'menu' => [
        'page' => 'Page',
    ],

    'data' => [
        'field_name' => [
            'template_child_id' => 'Template Child',
            'config' => [
                'show_intro' => 'Show Intro',
                'show_content' => 'Show Content',
                'show_tags' => 'Show Tags',
                'show_cover' => 'Show Cover',
                'show_banner' => 'Show Banner',
                'show_custom_field' => 'Show Custom Field',
                'with_child' => 'With Child',

                'child_create' => 'Create Child',
                'child_show_intro' => 'Show Intro',
                'child_show_content' => 'Show Content',
                'child_show_tags' => 'Show Tags',
                'child_show_cover' => 'Show Cover',
                'child_show_banner' => 'Show Banner',
                'child_show_custom_field' => 'Show Custom Field',
                'child_detail' => 'With Detail',
                'child_paginate' => 'With Paginate',
                'child_media' => 'With Media',

                'media' => 'With Media',
                'media_full_action' => 'Full Action',
                'media_paginate' => 'With Paginate',

                'limit' => 'Limit',
                'ordering' => 'Ordering'
            ],
        ],
    ],
    'table' => [
        'name' => 'List Page',
        'column_name' => [
            'action' => [
                'add_child' => 'Add Child'
            ],
        ],
        'filter' => [
            'is_only_parent' => 'Only Parent',
            'is_only_parent_option' => [
                'yes' => 'Yes',
                'no' => 'No'
            ],
            'has_detail' => 'Has Detail',
            'has_detail_option' => [
                'yes' => 'Yes',
                'no' => 'No'
            ],
        ]
    ],
    'form' => [
        'name' => 'Form Page',
        'label' => [
            'under' => 'Under',
            'child' => 'Child',
        ],
        'input_caption' => [],
        'input_description' => [],
    ],

    //--- media
    'media' => [
        'name' => 'Media',
        'data' => [
            'field_name' => [
                'youtube_id' => 'Youtube ID',
                'files' => [
                    'file' => 'File',
                    'thumbnail' => 'Thumbnail'
                ],
                'title' => 'Title',
                'description' => 'Description',
            ],
            'field_description' => [
                'youtube_id' => 'Only ID without url, Example : hZK640cDj2s'
            ],
        ],
        'table' => [
            'name' => 'List Media'
        ],
        'form' => [
            'input_caption' => [
                'from_youtube' => 'From Youtube ?',
            ],
            'input_description' => [
                'youtube_id' => 'Enter youtube id...',
                'title' => 'Enter title (optional)...',
                'description' => 'Enter description (optional)...'
            ],
        ],
    ],
];
