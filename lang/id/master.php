<?php

return [
    'name' => 'Data Master',

    'menu' => [
        'master' => 'MASTER',
        'api' => 'Manage API',
        'url' => 'Index URL',
        'template' => 'Template',
        'tags' => 'Tags'
    ],

    //--- api
    'api' => [
        'name' => 'Manage API',
        'alert' => [
            'regenerate' => 'Regenerate API successfully'
        ],
        'data' => [
            'name' => 'API',
            'field_name' => [
                'name' => 'Name',
                'description' => 'Description',
                'modules' => 'Module',
                'api_key' => 'API Key',
                'api_secret' => 'API Secret',
                'ip_address' => 'IP Address',
            ],
            'field_description' => [
                'modules' => 'For sorting which API modules can be accessed by API users',
                'ip_address' => 'To whitelist IP addresses that can be accessed by API users',
            ]
        ],
        'table' => [
            'name' => 'List API',
            'action' => [
                'regenerate' => 'Regenerate API',
            ]
        ],
        'form' => [
            'name' => 'Form API',
            'input_description' => [
                'name' => 'Enter name...',
                'description' => 'Enter description (optional)...',
                'ip_address' => 'IP Address, example : 127.0.0.1'
            ],
            'action' => [
                'add_ip' => 'Add IP'
            ],
        ],
    ],

    //--- url
    'url' => [
        'name' => 'Index URL',
        'data' => [
            'name' => 'URL',
            'field_name' => [
                'slug' => 'Slug / URL',
                'module' => 'Module',
                'urlable_id' => 'ID Relation',
                'urlable_type' => 'Class Relation'
            ],
            'field_description' => [
                'urlable_id' => 'ID from other table relation',
                'urlable_type' => 'Model class relation'
            ],
        ],
        'table' => [
            'name' => 'List URL',
            'column_name' => [
                'urlable' => 'URLable',
            ],
            'label' => [
                'not_from_module' => 'Not from module'
            ],
        ],
        'form' => [
            'name' => 'Form URL',
            'input_description' => [
                'slug' => 'Enter url...',
                'urlable_id' => 'Enter id Relation...',
                'urlable_type' => 'Enter class Relation...'
            ],
        ],
    ],

    //--- template
    'template' => [
        'name' => 'Template',
        'data' => [
            'field_name' => [
                'name' => 'Name',
                'module' => 'Module',
                'type' => 'Type',
                'filepath' => 'Filepath',
                'filename' => 'Filename'
            ],
            'field_description' => [
                'filename' => 'It is recommended to use all lowercase letters and replace spaces with dashes, Example : template-view (blade template naming)'
            ],
        ],
        'table' => [
            'name' => 'List Template',
            'label' => [
                'not_from_module' => 'Not from module'
            ],
        ],
        'form' => [
            'input_description' => [
                'name' => 'Enter name...',
                'filename' => 'Example : template-view'
            ],
        ],
    ],

    //--- tags
    'tags' => [
        'name' => 'Tags',
        'data' => [
            'field_name' => [
                'slug' => 'Slug',
                'standar' => 'Standar',
                'name' => 'Name',
                'description' => 'Description',
            ],
            'field_description' => [
                'slug' => 'It is recommended to use all lowercase letters and replace spaces with underscore, Example : tags_a',
                'approve' => 'Tags will be displayed and can be used',
                'standar' => 'Tags will be recommended upon use'
            ],
        ],
        'table' => [
            'name' => 'List Tags',
            'column_name' => [
                'used' => 'Used'
            ],
        ],
        'form' => [
            'input_description' => [
                'slug' => 'Enter slug...',
                'name' => 'Enter name...',
                'description' => 'Enter description (optional)...'
            ],
        ],
    ],
];