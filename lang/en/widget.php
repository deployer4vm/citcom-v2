<?php

return [
    'name' => 'Widget',
    
    'menu' => [
        'widget' => 'Widget'
    ],

    'data' => [
        'field_name' => [
            'code' => 'Code',
            'widget_set' => 'Widget Set',
            'type' => 'Type',
            'content' => [
                'image' => 'Image',
                'url' => 'URL',
                'child_limit' => 'Child Limit',
                'with_media' => 'With Media',
                'limit' => 'Limit',
                'category_limit' => 'Category Limit',
                'post_limit' => 'Post Limit',
                'post_selected' => 'Post Selected',
                'post_hits' => 'Post Hits',
                'album_limit' => 'Album Limit',
                'file_limit' => 'File Limit',
            ],
            'is_global' => 'Show In Global',
            'title' => 'Title',
            'description' => 'Description',
            'config' => [
                'ordering' => 'Ordering',
                'show_image' => 'Show Image',
                'show_url' => 'Show URL',
                'show_custom_field' => 'Show Custom Field',
            ],
        ],
        'field_description' => [
            'code' => 'It is recommended to use all lowercase letters and replace spaces with undescore, Example : code_name.'
        ],
    ],
    'table' => [
        'name' => 'List Widget'
    ],
    'form' => [
        'label' => [
            'select_type' => 'Select Widget Type'
        ],
        'input_caption' => [
            'moduleable_id ' => 'Module Content',
        ],
        'input_description' => [
            'code' => 'Enter code...',
            'content' => [
                'url' => 'Enter url (optional)...',
                'child_limit' => 'Enter child limit (optional)...',
            ],
            'title' => 'Enter title (optional)...',
            'description' => 'Enter description (optional)..',
        ],
    ],
];