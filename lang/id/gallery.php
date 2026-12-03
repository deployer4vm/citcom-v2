<?php

return [
    'name' => 'Gallery',
    
    'menu' => [
        'gallery' => 'Gallery'
    ],

    //--- category
    'category' => [
        'name' => 'Gallery Category',
        'data' => [
            'name' => 'Category',
            'field_name' => [
                'config' => [
                    'show_description' => 'Show Description',
                    'show_cover' => 'Show Cover',
                    'show_banner' => 'Show Banner',
                    'show_custom_field' => 'Show Custom Field',

                    'album_paginate' => 'Paginate',
                    'file_paginate' => 'Paginate',

                    'limit' => 'Limit',
                    'ordering' => 'Ordering'
                ],
            ],
        ],
        'table' => [
            'name' => 'List Category'
        ],
        'form' => [
            'input_caption' => [
                'template_list' => 'Template List',
                'template_detail' => 'Template Detail',
            ],
            'input_description' => []
        ],
    ],

    //--- album
    'album' => [
        'name' => 'Gallery Album',
        'data' => [
            'name' => 'Album',
            'field_name' => [
                'config' => [
                    'show_description' => 'Show Description',
                    'show_cover' => 'Show Cover',
                    'show_banner' => 'Show Banner',
                    'show_custom_field' => 'Show Custom Field',

                    'type_image' => 'Type Image',
                    'type_video' => 'Type Video',

                    'file_show_title' => 'Show Title',
                    'file_show_description' => 'Show Description',
                    'file_show_custom_field' => 'Show Custom Field',
                    'file_full_action' => 'Full Action',
                    'file_paginate' => 'Paginate',

                    'limit' => 'Limit',
                    'ordering' => 'Ordering'
                ],
            ],
        ],
        'table' => [
            'name' => 'List Album'
        ],
        'form' => [
            'input_description' => []
        ],
    ],

    //--- file
    'file' => [
        'name' => 'Gallery File',
        'data' => [
            'name' => 'File',
            'field_name' => [
                'type' => 'Type',
                'image_type' => 'Image Type',
                'video_type' => 'Video Type',
                'thumbnail' => 'Thumbnail',
                'title' => 'Title',
                'description' => 'Description',
                'config' => [
                    'show_title' => 'Show Title',
                    'show_description' => 'Show Description',
                    'show_custom_field' => 'Show Custom Field',
                ],
            ],
            'field_description' => [
                'youtube_id' => 'Only ID without url, Example : hZK640cDj2s'
            ],
            'label' => [
                'type_0' => 'Image',
                'type_1' => 'Video',
                'image_type_0' => 'Upload',
                'image_type_1' => 'Filemanager',
                'image_type_2' => 'URL',
                'video_type_0' => 'Upload',
                'video_type_1' => 'Youtube',
            ],
        ],
        'table' => [
            'name' => 'List Gallery File'
        ],
        'form' => [
            'input_caption' => [
                'upload' => 'File Upload',
                'filemanager' => 'Filemanager',
                'file_url' => 'URL File',
                'file_youtube' => 'Youtube ID'
            ],
            'input_description' => [
                'file_url' => 'Enter url file...',
                'file_youtube' => 'Enter youtube id...',
            ],
        ],
    ],
];