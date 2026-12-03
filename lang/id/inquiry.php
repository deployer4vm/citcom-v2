<?php

return [
    'name' => 'Inquiry',

    'menu' => [
        'inquiry' => 'Inquiry'
    ],

    'label' => [
        'latest_form' => 'Latest Form',
        'send_on' => 'send on',
    ],

    'mail' => [
        'inquiry_form' => [
            'name' => 'New submit form inquiry from :attribute'
        ],
        'inquiry_form_sender' => [
            'name' => ':attribute just sent a message'
        ],
    ],

    'notif' => [
        'inquiry_form' => 'New submit form inquiry',
    ],

    'data' => [
        'field_name' => [
            'body' => 'Body',
            'after_body' => 'After Body',
            'email' => 'Email',
            'mail_sender_template' => 'Template Email',
            'config' => [
                'show_body' => 'Show Body',
                'show_after_body' => 'Show After Body',
                'show_cover' => 'Show Cover',
                'show_banner' => 'Show Banner',
                'send_mail_sender' => 'Send Mail Sender',
                'show_custom_field' => 'Show Custom Field',

                'show_form' => 'Show Form',
                'form_validation_recaptcha' => 'Validation Recaptcha',
                'lock_form' => 'Lock Form',
                'lock_form_minute' => 'Lock in Minute',

                'show_map' => 'Show Map',
                'googlemap_key' => 'Google Map Key',
            ]
        ],
        'field_description' => [
            'email' => 'For notification if visitor submit the form'
        ],
    ],
    'table' => [
        'name' => 'List Inquiry'
    ],
    'form' => [
        'alert' => [
            'submit_success' => 'Submit form successfully, Thanks for your feedback',
        ],
        'label' => [
            'email_setting' => 'Email Setting',
            'select_type' => 'Select Type'
        ],
        'input_caption' => [
            'coordinate' => 'Coordinate',
        ],
        'input_description' => [
            'body' => 'Enter body (optional)...',
            'after_body' => 'Enter after body (optional)...',
            'mail_sender_template' => 'Enter text for email (optional)...',
            'config' => [
                'googlemap_key' => 'Enter google map key (optional)...',
                'map_longitude' => 'Enter longitude (optional)...',
                'map_latitude' => 'Enter latitude (optional)...',
                'lock_form_minute' => 'Enter number of minute for lock (optional)...'
            ]
        ],
    ],

    //--- field
    'field' => [
        'name' => 'Inquiry Field',
        'data' => [
            'name' => 'Field',
            'field_name' => [
                'label' => 'Label',
                'type' => 'Type',
                'placeholder' => 'Placeholder',
                'data_type' => [
                    'form_control' => 'Form Control',
                    'form_type' => 'Form Type'
                ],
                'properties' => [
                    'id'  => 'ID',
                    'class' => 'Class',
                    'attribute' => 'Attribute'
                ],
                'validation' => 'Validations',
                'is_unique' => 'Unique Field',
            ],
            'field_description' => [
                'name' => 'It is recommended to use all lowercase letters and replace spaces with undescore, Example : input_name.'
            ],
        ],
        'table' => [
            'name' => 'List Inquiry Field',
        ],
        'form' => [
            'input_description' => [
                'label' => 'Enter label...',
                'placeholder' => 'Enter placeholder (optional)...',
                'properties' => [
                    'id'  => 'ID html for tag form input',
                    'class' => 'Class html for tag form input',
                    'attribute' => 'Attribute html for tag form input',
                ],
            ]
        ],
    ],

    //--- form
    'inquiry_form' => [
        'name' => 'Inquiry Form',
        'alert' => [
            'unique_warning' => ''
        ],
        'data' => [
            'name' => 'Form',
            'field_name' => [
                'ip_address' => 'IP Address',
                'submit_time' => 'Submit Time'
            ],
        ],
        'table' => [
            'name' => 'List Form'
        ],
    ],
];