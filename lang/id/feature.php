<?php

return [
    'name' => 'Feature',

    'menu' => [
        'feature' => 'FEATURE',
        'config' => 'Configuration',
        'language_text' => 'Language Text',
        'filemanager' => 'Filemanager',
        'visitor' => 'Visitor',
    ],

    //-- notification
    'notification' => [
        'name' => 'Notification',
        'label' => [
            'new' => ':total New Notification',
            'nothing_new' => 'Nothing new yet',
            'read_more' => 'Read more',
            'show_all' => 'Show all notification'
        ],
        'data' => [
            'field_name'  => [
                'from'  => 'From',
                'read_at' => 'Read At',
            ],
        ],
        'table' => [
            'name' => 'List Notification',
            'header' => [
                'action' => [
                    'mark_as_read' => 'Mark As Read',
                ]
            ],
        ],
    ],

    //-- config
    'config' => [
        'name' => 'Configuration',
        'alert' => [
            'delete_file_failed' => 'Delete file failed'
        ],
        'form' => [
            'tab' => [
                'default' => 'Default',
                'socmed' => 'Social Media',
                'seo' => 'SEO',
                'package' => 'Packages',
                'system' => 'System Preferences',
            ],
            'label' => [
                'location_contact' => 'Location & Contact',
                'content' => 'Content',
                'google_analytics' => 'Google Analytics',
                'recaptcha' => 'Recaptcha',
                'text_editor' => 'Text Editor',
                'other' => 'Other',
                'cookie_consent' => 'Cookie Consent',
                'day' => 'Day',
            ],
            'input_description' => [
                'enter_value' => 'Enter value...',
                'package' => [
                    'recaptcha' => 'How to get SITE & SECRET key? Documentation here : <a href="https://cloud.google.com/recaptcha-enterprise/docs/create-key-website" target="_blank">Google Recaptcha</a>',
                    'tinymce_cdn' => 'How to get CDN / API ? Documentation here : <a href="https://www.tiny.cloud/auth/signup/" target="_blank">Tiny Cloud</a>',
                    'googlemap_key' => 'How to get API Key ? Documentation here : <a href="https://developers.google.com/maps/documentation/embed/get-api-key" target="_blank">Google MAP</a>',
                ],
                'seo' => [
                    'domain_verification' => 'How to get Domain Verification ? Documentation here : <a href="https://cloud.google.com/identity/docs/verify-domain" target="_blank">Google Cloud</a>',
                    'google_analytics' => 'How to get Domain Verification ? Documentation here : <a href="https://developers.google.com/analytics/devguides/collection/ga4" target="_blank">Google Analytics 4</a>',
                ],
            ],
        ],
    ],

    //-- filemanager
    'filemanager' => [
        'name' => 'Filemanager'
    ],

    //-- visitor
    'visitor' => [
        'name' => 'Visitor',
        'alert' => [
            'property_id_is_null' => 'ANALYTICS VIEW ID & Service Account Credentials not installed. Set analytics in config !'
        ],
        'label' => [
            'periode' => 'Periode',
            'user_type' => 'Visitor Type',
            'top_browser' => 'Top Browser',
            'visitor_view' => 'Visitor & View',
            'visitor_page' => 'Visitor Page',
            'most_visited_page' => 'Most Visited Page'
        ],
        'data' => [
            'name' => 'Data Visitor',
        ],
        'table' => [
            'column_name' => [
                'title' => 'Title',
                'active_user' => 'Active User',
                'full_page_url' => 'URL',
                'screen_page_view' => 'Screen Page View',
            ],
        ],
    ],

    //-- language text
    'language_text' => [
        'name' => 'Language Text',
        'form' => [
            'input_description' => [
                'lang' => 'Enter text...'
            ],
        ],
    ],
];
