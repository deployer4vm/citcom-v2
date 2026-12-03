<?php

return [
    'name' => 'Menu',

    'menu' => [
        'manage' => 'Menu'
    ],

    'data' => [
        'field_name' => [
            'title' => 'Title',
            'description' => 'Description',
            'config' => [
                'url' => 'URL',
                'target_blank' => 'Target Blank',
                'edit_public_menu' => 'Edit Menu',
                'icon' => 'Icon',
                'create_child' => 'Create Child',
                'image' => 'Image'
            ]
        ],
    ],
    'table' => [
        'name' => 'List Menu',
        'column_name' => [
            'action' => [
                'add_child' => 'Add Child'
            ],
        ],
    ],
    'form' => [
        'label' => [
            'under' => 'Under'
        ],
        'input_caption' => [
            'external_link' => 'External Link',
            'content' => 'Content'
        ],
        'input_description' => [
            'title' => 'Enter title (optional)...',
            'description' => 'Enter description (optional)..',
            'config' => [
                'url' => 'Enter url...',
                'icon' => 'Enter icon (optional)...'
            ]
        ],
    ],

    //--- category
    'category' => [
        'name' => 'Menu Category',
        'data' => [
            'name' => 'Category',
            'field_name' => [
                'code' => 'Code',
                'name'  => 'Name',
                'config' => [
                    'show_description' => 'Show Description',
                    'show_image' => 'Show Image',
                    'show_icon' => 'Show Icon'
                ],
            ],
            'field_description' => [
                'code' => 'It is recommended to use all lowercase letters and replace spaces with undescore, Example : code_name.'
            ],
        ],
        'table' => [
            'name' => 'Menu Category List',
        ],
        'form' => [
            'name' => 'Form Menu Category',
            'input_description' => [
                'code' => 'Enter code...',
                'name' => 'Enter name...'
            ],
        ],
    ],
];