<?php

return [
    'name' => 'Content',
    
    'menu' => [
        'content' => 'Content'
    ],

    'label' => [
        'addon_field' => 'Addon Field',
        'latest_post' => 'Latest Post'
    ],
    
    //--- section
    'section' => [
        'name' => 'Content Section',
        'data' => [
            'name' => 'Section',
            'field_name' => [
                'config' => [
                    'show_description' => 'Show Description',
                    'show_cover' => 'Show Cover',
                    'show_banner' => 'Show Banner',
                    'show_custom_field' => 'Show Custom Field',

                    'category' => 'With Category',
                    'category_show_description' => 'Show Description',
                    'category_show_cover' => 'Show Cover',
                    'category_show_banner' => 'Show Banner',
                    'category_show_custom_field' => 'Show Custom Field',
                    'category_multiple' => 'Multiple',
                    'category_detail' => 'With Detail',
                    'category_paginate' => 'With Paginate',

                    'post' => 'With Post',
                    'post_show_intro' => 'Show Intro',
                    'post_show_content' => 'Show Content',
                    'post_show_cover' => 'Show Cover',
                    'post_show_banner' => 'Show Banner',
                    'post_show_custom_field' => 'Show Custom Field',
                    'post_selected' => 'Selected',
                    'post_tags' => 'Tags',
                    'post_detail' => 'Detail',
                    'post_paginate' => 'Paginate',
                    'post_latest' => 'Latest',
                    'post_latest_limit' => 'Latest Limit',

                    'post_media' => 'With Media',
                    'post_media_full_action' => 'Full Action',
                    'post_media_paginate' => 'With Paginate',

                    'limit' => 'Limit',
                    'ordering' => 'Ordering'
                ],
            ],
        ],
        'table' => [
            'name' => 'List Section'
        ],
        'form' => [
            'input_caption' => [
                'template_list' => 'Template List',
                'template_detail_category' => 'Template Detail Category',
                'template_detail_post' => 'Template Detail Post',
            ],
            'action' => [
                'add' => 'Add'
            ],
        ],
    ],

    //--- category
    'category' => [
        'name' => 'Content Category',
        'data' => [
            'name' => 'Category',
            'field_name' => [
                'config' => [
                    'show_description' => 'Show Description',
                    'show_cover' => 'Show Cover',
                    'show_banner' => 'Show Banner',
                    'show_custom_field' => 'Show Custom Field',

                    'post_paginate' => 'Paginate',

                    'limit' => 'Limit',
                    'ordering' => 'Ordering'
                ],
            ],
        ],
        'table' => [
            'name' => 'List Category'
        ]
    ],

    //--- post
    'post' => [
        'name' => 'Content Post',
        'data' => [
            'name' => 'Post',
            'field_name' => [
                'posted_by_alias' => 'Posted By Alias',
                'publish_time' => 'Publish Time',
                'publish_end' => 'Publish End',
                'config' => [
                    'show_intro' => 'Show Intro',
                    'show_content' => 'Show Content',
                    'show_cover' => 'Show Cover',
                    'show_banner' => 'Show Banner',
                    'show_custom_field' => 'Show Custom Field',

                    'media' => 'With Media',
                    'media_full_action' => 'Full Action',
                    'media_paginate' => 'With Paginate',

                    'limit' => 'Limit',
                    'ordering' => 'Ordering'
                ],
            ],
            'label' => [
                'selected_0' => 'Unselect',
                'selected_1' => 'Select'
            ],
        ],
        'table' => [
            'name' => 'List Post'
        ],
        'form' => [
            'input_description' => [
                'posted_by_alias' => 'Enter post by (optional)...',
                'publish_time' => 'Select date publish time',
                'publish_end' => 'Select date publish end',
            ]
        ],
    ],

    //--- post media
    'post_media' => [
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