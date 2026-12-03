<?php

return [
    //-- menu
    'menu' => [
        'modules' => 'MODULES'
    ],
    
    //--- data
    'data' => [
        'not_found' => ':attribute not found :(',
        'empty' => 'Data :attribute is empty',
        'field_empty' => ':attribute is empty',
        'deleted' => 'Data deleted',
    ],

    //--- filter
    'filter' => [
        'caption' => 'Filter',
        'limit' => 'Limit',
        'range' => 'Range',
        'search' => 'Search',
        'search_keyword' => 'Enter keyword...',
        'search_result' => 'Search results from',
        'ordering' => 'Ordering',
        'ordering_label' => [
            'ASC' => 'Ascending',
            'DESC' => 'Descending'
        ],
        'clear_filter' => 'Clear Filter',
    ],

    //--- button
    'button' => [
        'add' => 'Create',
        'add_attribute' => 'Create :attribute',
        'add_new' => 'Create New',
        'add_new_attribute' => 'Create New :attribute ',
        'edit' => 'Edit',
        'edit_attribute' => 'Edit :attribute',
        'delete' => 'Delete',
        'delete_attribute' => 'Delete :attribute',
        'approve' => 'Approve',
        'approve_attribute' => 'Approve :attribute',
        'reject' => 'Reject',
        'reject_attribute' => 'Reject :attribute',
        'save' => 'Save',
        'save_change' => 'Save Change',
        'save_exit' => 'Save & Exit',
        'save_change_exit' => 'Save Change & Exit',
        'change' => 'Change',
        'reset' => 'Reset',
        'remove' => 'Remove',
        'restore' => 'Restore',
        'send' => 'Send',
        'close' => 'Close',
        'cancel' => 'Cancel',
        'clear' => 'Clear',
        'back' => 'Back',
        'trash' => 'Trash',
        'detail' => 'Detail',
        'preview' => 'Preview',
        'view_more' => 'View More',
        'view_detail' => 'View Detail',
        'reply' => 'Reply',
        'copy' => 'Copy',
        'reset_position' => 'Reset Position',
        'drag_drop' => 'Drag & Drop',
        'upload' => 'Upload',
        'download' => 'Download'
    ],

    //--- table
    'table' => [
        'column_name' => [
            'title' => 'Title',
            'name' => 'Name',
            'module' => 'Module',
            'date' => 'Date',
            'approval' => 'Approval',
            'status' => 'Status',
            'hits' => 'Hits',
            'public' => 'Public',
            'created' => 'Created',
            'created_by' => 'Created By',
            'updated' => 'Updated',
            'updated_by' => 'Updated By',
            'deleted' => 'Deleted',
            'action' => 'Action'
        ],
        'label' => [
            'by' => 'by'
        ],
        'action' => [
            'position' => 'Set Position',
        ]
    ],

    //--- form
    'form' => [
        'name' => 'Form',
        'name_attribute' => 'Form :attribute',
        'input_caption' => [
            'multiple_lang' => 'Multiple Language',
            'slug' => 'Slug / Url',
            'name' => 'Name',
            'description' => 'Description',
            'title' => 'Title',
            'intro' => 'Intro',
            'content' => 'Content',
            'cover' => 'Cover',
            'banner' => 'Banner',
            'alt' => 'Alt',
            'meta_title' => 'Meta Title',
            'meta_description' => 'Meta Description',
            'meta_keywords' => 'Meta Keywords',
            'approval' => 'Approval',
            'locked' => 'Locked',
            'detail' => 'Detail',
        ],
        'input_description' => [
            'slug' => 'It is recommended to use all lowercase letters and replace spaces with dashes, Example : slug-name. Otherwise it will be converted by the system',
            'slug_placeholder' => 'Enter slug...',
            'multiple_lang' => 'Does this data have multiple languages',
            'title' => 'Enter title...',
            'name' => 'Enter name...',
            'intro' => 'Enter intro (optional)...',
            'content' => 'Enter content (optional)...',
            'description' => 'Enter description (optional)...',
            'meta_title' => 'Enter meta title (optional)...',
            'meta_description' => 'Enter meta description (optional)...',
            'meta_keywords' => 'Enter meta keywords (optional)...',
            'locked' => 'Data cannot be deleted',
            'detail' => 'With detail view',
        ],
        'label' => [
            'required' => 'Required'
        ]
    ],

    //--- label
    'label' => [
        'go_home' => 'Go Home',
        'goto_web' => 'View Website',
        'show_all' => 'Show All',
        'view_all' => 'View All',
        'view_detail' => 'View Detail',
        'select' => 'Select',
        'switch_attribute' => 'Switch to :attribute',
        'language' => 'Language',
        'you' => 'You',
        'allowed' => 'allowed',
        'pixel' => 'Pixel',
        'max_size' => 'Max Size',
        'browse' => 'Browse',
        'show_form' => 'Show Form',
        'show' => 'Show',
        'show_more' => 'Show More',
        'hide' => 'Hide',
        'setting' => 'Setting',
        'seo' => 'SEO',
        'visitor' => 'Visitor',
        'feed' => 'Feed',
        'sitemap' => 'Sitemap',
        'separated_comma' => 'Separated by comma (,)',
        'lower_case' => '',
        'record' => 'Record',
        'public' => 'Public',
        'config' => 'Configuration',
        'custom_field' => 'Custom Field',
        'change_position' => 'Change Position',
        'position_up' => 'Position UP',
        'position_down' => 'Position DOWN',
        'drag_position' => 'Drag to change Position',
        'approval_caption' => 'Approval',
        'approval_request' => 'Request Approval',
        'no_page' => 'Has no pages',
        'by' => 'By',
        'dropzone' => [
            'drop_image' => 'Drop image here or click to upload.',
            'upload_up_to' => 'Upload up to 10 image',
        ],
        'optional' => [
            1 => 'Yes',
            0 => 'No',
        ],
        'active' => [
            'Inactive',
            'Active'
        ],
        'publish' => [
            1 =>'Publish',
            0 => 'Draft',
        ],
        'approval' => [
            'Rejected',
            'Approved',
            'Need Approval',
        ],
        'read' => [
            'Unread',
            'Read'
        ],
    ],
];