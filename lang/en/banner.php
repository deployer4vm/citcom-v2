<?php

return [
    'name' => 'Banner',

    'menu' => [
        'banner' => 'Banner'
    ],

    'data' => [
        'field_name' => [
            'config' => [
                'show_description' => 'Show Description',
                'show_custom_field' => 'Show Custom Field',
                
                'type_text' => 'Type Text',
                'type_image' => 'Type Image',
                'type_video' => 'Type Video',

                'file_show_title' => 'Show Title',
                'file_show_description' => 'Show Description',
                'file_show_url' => 'Show URL',
                'file_show_custom_field' => 'Show Custom Field',
                'file_full_action' => 'File Full Action',

                'limit' => 'Limit',
                'ordering' => 'Ordering'
            ],
        ],
    ],
    'table' => [
        'name' => 'List Banner'
    ],
    'form' => [
        'input_description' => [],
    ],

    //--- file
    'file' => [
        'name' => 'Banner File',
        'data' => [
            'name' => 'File',
            'field_name' => [
                'type' => 'Type',
                'image_type' => 'Image Type',
                'video_type' => 'Video Type',
                'thumbnail' => 'Thumbnail',
                'url' => 'URL',
                'title' => 'Title',
                'description' => 'Description',
                'config' => [
                    'show_title' => 'Show Title',
                    'show_description' => 'Show Description',
                    'show_url' => 'Show URL',
                    'show_custom_field' => 'Show Custom Field',
                ],
            ],
            'field_description' => [
                'youtube_id' => 'Only ID without url, Example : hZK640cDj2s'
            ],
            'label' => [
                'type_0' => 'Image',
                'type_1' => 'Video',
                'type_2' => 'Text',
                'image_type_0' => 'Upload',
                'image_type_1' => 'Filemanager',
                'image_type_2' => 'URL',
                'video_type_0' => 'Upload',
                'video_type_1' => 'Youtube',
            ],
        ],
        'table' => [
            'name' => 'List Banner File'
        ],
        'form' => [
            'input_caption' => [
                'upload' => 'File Upload',
                'filemanager' => 'Filemanager',
                'file_url' => 'URL File',
                'file_youtube' => 'Youtube ID'
            ],
            'input_description' => [
                'url' => 'Enter url (optional)...',
                'file_url' => 'Enter url file...',
                'file_youtube' => 'Enter youtube id...'
            ],
        ],
    ],
];