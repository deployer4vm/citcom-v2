<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',

    'alert' => [
        'warning_forgot_password' => 'It is recommended to reset the password if you forget it',
        'login_request' => 'To access the page, you must first login',
        'lock_warning' => 'You have failed to login :attr_failed time. 
            If you have failed :attr_failed_def times, the form will be closed for :attr_hour hours.',
        'lock_form' => 'Login form is locked',
    ],

    //--- login
    'login' => [
        'name' => 'Login',
        'name_backend' => 'Authentication Required',
        'description' => 'Sign in to your account',
        'label' => [
            'forgot_password' => 'Forgot Password ?',
            'back_to' => 'Return to Login',
        ],
        'alert' => [
            'not_found' => 'The account you are trying to login is not registered or has been deactivated',
            'success' => 'Login Successfully',
            'failed' => 'Incorrect Username / Password, please try again!'
        ],
        'form' => [
            'input_caption' => [
                'username' => 'Username / Email',
                'password' => 'Password',
                'remember_me' => 'Remember me',
                'recaptcha' => 'Recaptcha',
            ],
            'input_description' => [
                'username' => 'Enter username / email...',
                'password' => 'Enter password',
            ],
            'action' => [
                'signin' => 'Sign In',
            ]
        ],
        'mail' => [
            'login_failed' => [
                'name' => 'User Activity Login Failed',
                'description' => 'Data login user :'
            ],
        ]
    ],

    //--- logout
    'logout' => [
        'name' => 'Log Out',
        'alert' => [
            'success' => 'Logout successfully'
        ],
    ],

    //--- forgot password
    'forgot_password' => [
        'name' => 'Forgot Password',
        'description' => 'Enter your email address and we will send you a link to reset your password.',
        'form' => [
            'input_caption' => [
                'email' => 'Email',
            ],
            'input_description' => [
                'email' => 'Enter email',
            ],
            'action' => [
                'send' => 'Send',
            ]
        ],
    ],

    //-- reset Password
    'reset_password' => [
        'name' => 'Reset Password',
        'description' => 'Reset Password',
        'form' => [
            'input_caption' => [
                'password' => 'New Password',
                'password_confirmation' => 'Repeat Password',
            ],
            'input_description' => [
                'password' => 'Enter password',
                'password_confirmation' => 'Repeat password',
            ],
            'action' => [
                'reset' => 'Reset Password',
            ]
        ],
    ],

    //--- Register
    'register' => [
        'name' => 'Register',
        'description' => 'Please fill out the form below',
        'form' => [
            'input_caption' => [
                'name' => 'Full Name',
                'email' => 'Email',
                'username' => 'Username',
                'password' => 'Password',
                'password_confirmation' => 'Password Confirm',
                'phone' => 'Phone',
                'recaptcha' => 'Recaptcha',
                'agree' => 'By Clicking Register, you agree to our Terms & Conditions and Privacy Policy.'
            ],
            'input_description' => [
                'name' => 'Enter name...',
                'email' => 'Enter email...',
                'username' => 'Enter username...',
                'password' => 'Enter password...',
                'password_confirmation' => 'Enter password confirm...',
                'phone' => 'Enter phone...',
            ],
            'action' => [
                'signup' => 'Sign Up'
            ]
        ],
        'label' => [
            'dont_have_account' => 'Dont have an account yet?',
            'form_locked' => 'The registration form has been closed',
            'form_open' => 'The form will be opened on the date :attribute',
            'form_close' => 'The form has been closed, please come back later',
            'notif_title' => 'New user register',
            'notif_text' => 'A user named :attribute has just registered'
        ],
        'alert' => [
            'success' => 'Register successfully',
            'success_activate' => 'Register successfully. Activation link has been sent, please check your inbox / spam on your email',
            'info_active' => 'Your account has been activated, please login',
            'warning_expired' => 'The activation url has expired',
            'failed' => 'Registration failed, please try again'
        ]
    ],

    //--- Activate Account
    'activate' => [
        'name' => 'Activate Account',
        'description' => 'Please enter your email to send your account activation link',
        'form' => [
            'input_caption' => [
                'email' => 'Email',
                'recaptcha' => 'Recaptcha'
            ],
            'input_description' => [
                'email' => 'Enter email...',
            ],
            'action' => [
                'activate' => 'Activate'
            ],
        ],
        'alert' => [
            'info_active' => 'The activation link has been sent, please check your inbox / spam on your email',
            'activate_success' => 'Your account is active now please login.',
            'not_found' => 'The email you are trying to enter is active / not registered',
        ],
        'mail' => [
            'title' => 'Activate Account',
            'text' => 'Click the button below to activate your account',
            'action' => [
                'activate' => 'Activate'
            ]
        ]
    ]
    
];
