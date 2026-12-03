<?php

return [
    'caption' => [
        'success' => 'Success',
        'failed' => 'Failed',
        'info' => 'Info',
        'warning' => 'Warning',
    ],

    'text' => [
        'read_success' => 'Get :attribute successfully',
        'read_failed' => 'Get :attribute failed',
        'create_success' => ':attribute successfully created',
        'create_failed' => 'Create :attribute failed',
        'submit_success' => ':attribute successfully submit',
        'update_success' => ':attribute successfully updated',
        'update_failed' => 'Edit :attribute failed',
        'upload_success' => 'Upload :attribute success',
        'upload_failed' => 'Upload :attribute failed',
        'delete_success' => ':attribute successfully deleted',
        'delete_failed' => 'Delete :attribute failed',
        'delete_failed_used' => 'Delete :attribute failed, still have relation / locked',
        'restore_success' => ':attribute successfully restored',
        'restore_failed' => ':attribute restored failed, because the main data has been deleted',
        'reset_success' => 'Reset :attribute successfully',
        'reset_failed' => 'Reset :attribute failed, try again',
        'need_approval' => 'Requires approval',
        'activate' => 'Activate :attribute successfully',
        'inactivate' => 'Inactivate :attribute successfully',
        'approved' => 'Approve :attribute successfully',
        'rejected' => 'Reject :attribute successfully',
        'data_have_relation' => ':attribute have relation',
        
        'warning_link_expired' => 'The link will automatically expire in 3 hours',
        'link_expired' => 'URL has expired',

        'suspend' => 'Your :attribute has been suspended/maintained, contact the developer for a more detailed explanation'
    ],
    
    'modal' => [
        'title' => [
            'delete_confirm' => 'You won\'t be able to return this!',
            'delete_confirm_trash' => 'Data will be moved to trash!',
            'restore_confirm' => 'Data will be returned!',
            'approval_confirm' => 'Approval Confirm',
            'reset_confirm' => 'You won\'t be able to return this!',
        ],
        'text' => [
            'confirm' => 'Are you sure?',
            'delete_attribute_confirm' => 'Are you sure you want to remove the :attribute ?',
            'approval_attribute_confirm' => 'Are you sure you want to approval the :attribute ?',
        ],
        'action' => [
            'delete_yes' => 'Yes, Delete',
            'reset_yes' => 'Yes, Reset',
            'approval_yes' => 'Yes, Proccess',
            'no_cancel' => 'No, thank you',
        ]
    ],

    'error' => [
        'offline' => [
            'caption' => 'Your Offline',
            'description' => 'You are currently not connected to any networks.'
        ],
        401 => [
            'caption' => 'Unauthorized',
            'description' => '',
        ],
        403 => [
            'caption' => 'Forbidden',
            'description' => 'You do not have permission to access / on this server.',
        ],
        404 => [
            'caption' => 'Not Found',
            'description' => 'Ops, the page you are looking for was not found',
        ],
        419 => [
            'caption' => 'Page Expired',
            'description' => '',
        ],
        429 => [
            'caption' => 'Too Many Requests',
            'description' => '',
        ],
        500 => [
            'caption' => 'Server Error',
            'description' => 'Something went wrong on our server',
        ],
        503 => [
            'caption' => 'Service Unavailable',
            'description' => '',
        ],
    ],
];