<?php

return [
    'name' => 'Document',

    'menu' => [
        'document' => 'Document',
    ],

    'label '=> [
        'latest_document' => 'Latest Document',
        'date' => 'Date'
    ],

    'data' => [
        'field_name' => [
            'template_child_id' => 'Template Child',
            'config' => [
                'show_description' => 'Show Description',
                'show_cover' => 'Show Cover',
                'show_banner' => 'Show Banner',
                'show_custom_field' => 'Show Custom Field',
                'roles' => 'Roles',

                'limit' => 'Limit',
                'ordering' => 'Ordering'
            ],
        ],
    ],
    'table' => [
        'name' => 'List Document',
        'column_name' => [
            'action' => [
            ],
        ],
    ],
    'form' => [
        'name' => 'Form Document',
        'label' => [
            'under' => 'Under',
            'child' => 'Child',
        ],
        'input_caption' => [],
        'input_description' => [],
    ],

    'file' => [
        'name' => 'Document File',
        'column_name' => [
            'file' => 'File',
            'title' => 'Title',
            'type' => 'Type',
            'download' => 'Download',
            'status' => 'Status',
            'action' => [
            ],
            'config' => [
                'show_title' => 'Show Title',
                'show_description' => 'Show Description',
                'show_cover' => 'Show Cover',
                'show_banner' => 'Show Banner',

                'limit' => 'Limit',
                'ordering' => 'Ordering'
            ],
        ],
        'type' => [
            'file' => 'File',
            'filemanager' => 'File Manager',
            'url' => 'URL',
        ],
        'table' => [
            'name' => 'List Document File',
        ]
    ],
];
