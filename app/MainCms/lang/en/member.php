<?php

return [
    'name' => 'Member',

    'menu' => [
        'member' => 'Member',
        'company_category' => 'Service Category',
        'company_stack' => 'Expertise',
        'company_industry' => 'Industry',
        'profile' => 'Profile',
        'c_levels' => 'C Levels',
        'product' => 'Product',
        'portofolios' => 'Portofolios',
    ],

    'label' => [

    ],

    //--- Service Category
    'category' => [
        'name' => 'Service Category',
        'data' => [
            'field_name' => [
                'name' => 'Name',
                'description' => 'Description',
            ],
        ],
        'table' => [
            'name' => 'List Service Category',
        ],
        'form' => [
            'input_description' => [
                'name' => 'Enter Name...',
                'description' => 'Enter Description...',
            ],
        ],
    ],

    //--- Industry
    'industry' => [
        'name' => 'Industry',
        'data' => [
            'field_name' => [
                'name' => 'Name',
                'description' => 'Description',
            ],
        ],
        'table' => [
            'name' => 'List Industry',
        ],
        'form' => [
            'input_description' => [
                'name' => 'Enter Name...',
                'description' => 'Enter Description...',
            ],
        ],
    ],

    //--- stack
    'stack' => [
        'name' => 'Expertise',
        'data' => [
            'field_name' => [
                'name' => 'Name',
                'with_child' => 'With Child',
            ],
            'field_description' => [
                'with_child' => 'Does this data have children',
            ],
        ],
        'table' => [
            'name' => 'List Expertise',
        ],
        'form' => [
            'label' => [
                'under' => 'Under',
                'child' => 'Child',
            ],
            'input_description' => [
                'name' => 'Enter Name...',
            ],
        ],
    ],

    //--- member
    'data' => [
        'field_name' => [
            'c_level_person' => 'C Level Person',
            'company_name' => 'Company Name',
            'company_type' => 'Company Type',
            'description' => 'About',
            'province_id' => 'Province',
            'city_id' => 'City',
            'category_id' => 'Service Category',
            'stack_id' => 'Expertise',
            'company_address' => 'Address',
            'company_website' => 'Website',
            'company_email' => 'Email',
            'company_phone' => 'Phone',
            'business_cores' => 'Industry',
            'year_start' => 'Year Establishment',
            'number_of_employees' => 'Number of Employees',
            'file_compro' => 'Company Profile (PDF)',
            'url_compro' => 'Link Compro',
            'c_level_name' => 'C-Level Full Name',
            'c_level_position' => 'C-Level Position',
            'c_level_email' => 'C-Level Email',
            'c_level_phone' => 'C-Level Phone',
            'it_training' => 'IT Training',
            'it_hardware' => 'IT Hardware Procurement',
            'revenue' => 'Annual Revenue',
            'funding' => 'Research Funding',
            'reasons' => 'Reasons',
            'expectations' => 'Expectations',
            'contributions' => 'Contributions',
            'lat' => 'Latitude',
            'long' => 'Longitude',
            'intro' => 'Tagline',
            'social_media' => 'Social Media URL',
            'config' => [
                'show_description' => 'Show Description',
                'show_category' => 'Show Category',
                'show_stack' => 'Show Expertise',
                'show_url_compro' => 'Show Url Compro',
                'show_file_compro' => 'Show File Compro',
                'show_cover' => 'Show Cover',
                'show_banner' => 'Show Banner',
                'show_custom_field' => 'Show Custom Field',
                'show_social_media' => 'Show Social Media',
                'show_product' => 'Show Product',
                'show_portofolio' => 'Show Portofolio',

                'media' => 'With Media',
                'media_full_action' => 'Full Action',
                'media_paginate' => 'With Paginate',

                'limit' => 'Limit',
                'ordering' => 'Ordering',
            ],
        ],
        'label' => [
            'selected_0' => 'Unselect',
            'selected_1' => 'Select',
            'employees_count' => [
                "1" => "2 - 9",
                "2" => "10 - 49",
                "3" => "50 - 249",
                "4" => "250 - 999",
                "5" => "1,000 - 9,999",
                "6" => "10,000+"
            ],
            'revenue' => [
                "1" => "< 5 M",
                "2" => "5-15 M",
                "3" => "15-50 M",
                "4" => "> 50 M"
            ]
        ],
    ],
    'table' => [
        'name' => 'List Member',
    ],
    'form' => [
        'input_caption' => [
            '0' => 'Pending',
            '1' => 'Active',
            '2' => 'Non-Active',
        ],
        'input_description' => [
            'c_level_person' => 'C Level Person',
            'company_name' => 'Company Name',
            'company_type' => 'Company Type',
            'province_id' => 'Province',
            'city_id' => 'City',
            'category_id' => 'Service Category',
            'stack_id' => 'Company Stuck',
            'company_address' => 'Company Address',
            'company_website' => 'Company Website',
            'company_email' => 'Company Email',
            'company_phone' => 'Company Phone',
            'business_cores' => 'Industry',
            'year_start' => 'Year Establishment',
            'number_of_employees' => 'Number of Employees',
            'file_compro' => 'Company Profile (PDF)',
            'url_compro' => 'Link Compro',
            'c_level_name' => 'C-Level Full Name',
            'c_level_position' => 'C-Level Position',
            'c_level_email' => 'C-Level Email',
            'c_level_phone' => 'C-Level Phone',
            'revenue' => 'Annual Revenue',
            'lat' => 'Latitude',
            'long' => 'Longitude',
            'intro' => 'Enter Tagline ...',
            'description' => 'Enter About ...',
            'it_training' => 'IT Training (Write down your company services in IT Training)',
            'it_hardware' => 'Hardware / IT Hardware Procurement (Write down your company services in IT Hardware Procurement)',
            'funding' => 'Are you need a funding for research or any development that you need in the future? How much',
            'reasons' => 'What convinced you to become CITCOM member?',
            'expectations' => 'What do you expect from joining this community?',
            'contributions' => 'What contribution can you make to this community?',
        ],
    ],

    //--- member media
    'media' => [
        'name' => 'Media',
        'data' => [
            'field_name' => [
                'files' => [
                    'file' => 'File',
                    'thumbnail' => 'Thumbnail'
                ],
                'title' => 'Title',
                'description' => 'Description',
                'category' => 'Category',
                'client' => 'Client',
                'project_schedule' => 'Project Years'
            ],
        ],
        'table' => [
            'name' => 'List Media'
        ],
        'form' => [
            'input_description' => [
                'title' => 'Enter title',
                'description' => 'Enter description'
            ],
        ],
    ],

    //alert
    'alert' => [
        'send_confirmation_mail' => 'Email confirmation sent successfully, please check your inbox/spam on your email',
    ],

    'mail' => [
        'email_confirmation' => [
            'title' => 'Citcom Notification',
            'description' => '',
        ]
    ],
];
