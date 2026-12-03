<?php

return [
    'name' => 'User',
    'description' => '',
    
    'menu' => [
        'users' => 'USERS',
        'user_management' => 'User Management',
        'user' => 'User',
        'role' => 'Role',
        'log' => 'Log',
        'login_failed' => 'Login Failed'
    ],

    'alert' => [
        'activate' => 'Activate user successfully',
        'inactive' => 'User inactive',
        'send_verification_mail' => 'Email verification link has been sent successfully, please check your inbox/spam on your email',
        'verification_mail' => 'Email successfully verified',
    ],

    'label' => [
        'show_password' => 'Show password',
        'hide_password' => 'Hide password'
    ],
    
    'mail' => [
        'email_verification' => [
            'title' => 'Email Verification',
            'description' => 'Verify the email :attribute to get email notifications.
                Click the button below to verify',
            'action' => [
                'verification' => 'Verify'
            ]
        ]
    ],

    //--- user
    'data' => [
        'name' => 'Data User',
        'field_name' => [
            'name' => 'Name',
            'email' => 'Email',
            'username' => 'Username',
            'email_verified' => 'Email Verified',
            'email_verified_label' => [
                'Email has not been verified',
                'Email verified on date :date',
            ],
            'email_verified_at' => 'Email Verified At',
            'active' => 'Active',
            'active_at' => 'Active At',
            'phone' => 'Phone',
            'avatar' => 'Photo',
            'password' => 'Password',
            'remember_token' => 'Remember Token',
            'notif_setting' => [
                'email_login_failed' => 'Login Failed (Activity)',
                'app_inquiry_form' => 'Inquiry Form',
                'email_inquiry_form' => 'Inquiry Form'
            ],
            'note' => 'Note',
        ],
        'field_description' => [
            'password' => 'Password must contain at least 1 uppercase & lowercase letters, numbers & characters(!@$#%). Example: adMin123#',
            'username' => 'Username must use lowercase letters & no spaces. Example: Johndoe',
            'notif_setting' => [
                'email_login_failed' => 'If a user fails to log in 5 times then you will get a notification failed login activity to your email',
                'app_inquiry_form' => 'If a visitor submits an inquiry form, you will get a notification in the application',
                'email_inquiry_form' => 'If a visitor submits an inquiry form, you will get a notification to your email'
            ],
        ]
    ],
    'table' => [
        'name' => 'List User',
        'column_name' => [
            'activity' => 'Activity',
        ],
        'label' => [
            'no_activity' => 'No Activity',
            'no_role' => 'No Role'
        ],
        'action' => [
            'bypass' => 'Bypass Login'
        ],
    ],
    'form' => [
        'name' => 'Form User',
        'input_caption' => [
            'password_confirmation' => 'Password Confirm'
        ],
        'input_description' => [
            'name' => 'Enter name...',
            'email' => 'Enter email...',
            'phone' => 'Enter phone number (optional)...',
            'note' => 'Enter note (optional)...',
            'username' => 'Enter username...',
            'password' => 'Enter password...',
            'password_confirmation' => 'Enter password confirm...',
        ],
        'label' => [
            'data' => 'Data',
            'account' => 'Account',
            'profile' => 'Profile',
            'notification' => 'Notification',
            'email' => 'Email',
            'apps' => 'Apps',
        ]
    ],

    //-- session
    'session' => [
        'data' => [
            'name' => 'Session',
            'field_name' => [
                'ip_address' => 'IP Address',
                'first_access' => 'First Login',
                'last_login' => 'Last Login',
                'last_activity' => 'Last Activity',
                'last_seen' => 'Last Online',
                'user_agent' => 'User Agent'
            ],
            'label' => [
                'login_location' => 'Login Location'
            ]
        ],
        'table' => [
            'name' => 'List Session',
            'column_name' => [
                'country' => 'Country',
                'regional' => 'Regional',
                'city' => 'City',
                'time_zone' => 'Time Zone'
            ]
        ],
    ],

    //--- profile
    'profile' => [
        'name' => 'Profile',
        'alert' => [
            'email_verification' => '<b>Email not verified</b>, Please verify your email to get notifications. :url',
            'old_password_wrong' => 'Current password is wrong'
        ],
        'data' => [
            'field_name' => [
                'gender' => 'Gender',
                'date_of_birth' => 'Date of Birth',
                'address' => 'Address',
                'postal_code' => 'Postal Code',
                'social_media' => 'Social Media',
            ],
            'label' => [
                'gender_0' => 'Female',
                'gender_1' => 'Male',
                'twitter' => 'Twitter',
                'website' => 'Website',
                'youtube' => 'Youtube',
                'facebook' => 'Facebook',
                'linkedin' => 'Linkedin',
                'instagram' => 'Instagram',
                'pinterest' => 'Pinterest'
            ],
        ],
        'form' => [
            'name' => 'Form Profile',
            'input_caption' => [
                'old_password' => 'Current Password',
            ],
            'input_description' => [
                'old_password' => 'Enter current password...',
                'date_of_birth' => 'Select date of birth (optional)...',
                'address' => 'Enter address (optional)...',
                'postal_code' => 'Enter postal code (optional)...',
                'social_media' => 'Enter url (optional)...',
            ],
            'action' => [
                'verification' => 'Verify now',
            ]
        ],
    ],

    //--- log
    'log' => [
        'name' => 'Log',
        'label' => [
            'last_log' => 'Last Log'
        ],
        'data' => [
            'field_name' => [
                'ip_address' => 'IP Address',
                'user_id' => 'User',
                'section' => 'Section',
                'subsection' => 'Subsection',
                'attribute' => 'Attribute',
                'content' => 'Content',
                'created_at' => 'Date'
            ]
        ],
        'table' => [
            'name' => 'List Log',
        ],
    ],

    //--- login failed
    'login_failed' => [
        'name' => 'Login Failed',
        'data' => [
            'field_name' => [
                'ip_address' => 'IP Address',
                'username' => 'Username',
                'password' => 'Password',
                'user_type' => 'User Type',
                'failed_time' => 'Time'
            ],
            'label' => [
                'user_type_0' => 'Backend',
                'user_type_1' => 'Frontend'
            ],
        ],
        'table' => [
            'name' => 'List Login Failed',
        ],
    ],

    //--- role
    'role' => [
        'name' => 'Role',
        'data' => [
            'field_name' => [
                'label' => 'Label',
                'name' => 'Name',
                'guard_name' => 'Guard Name',
                'level' => 'Level',
                'with_permission' => 'With Permission'
            ],
            'field_description' => [
                'name' => 'Names will be generated in lowercase & spaces replaced with underscores, for example: Example Create -> example_create',
                'with_permission' => 'Can the permission selected in role form. If no, permission selected in form user'
            ],
        ],
        'table' => [
            'name' => 'List Role',
        ],
        'form' => [
            'name' => 'Form Role',
            'input_description' => [
                'label' => 'Enter label...',
                'name' => 'Enter name...'
            ],
            'label' => [
                'manage_access' => 'Manage Access',
            ]
        ],
    ],

    //--- permission
    'permission' => [
        'name' => 'Permission'
    ],
];