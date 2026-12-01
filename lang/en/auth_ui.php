<?php

return [
    'login_identifier' => 'Email, phone number or username',
    'token' => 'Six-digit code',
    'reset_subject' => 'Password reset',
    'code_message' => 'Your password reset code is :code.',
    'code_expiry' => 'The code expires in :minutes minutes.',
    'javascript' => 'Enable JavaScript to use this form.',
    'forgot' => 'Forgot password?',
    'back_to_login' => 'Back to sign in',
    'create_account' => 'Create an account',
    'remember' => 'Remember me',
    'show_password' => 'Show password',
    'hide_password' => 'Hide password',
    'password_confirmation' => 'Confirm password',
    'link_sent' => 'If an active account matches this address, you will receive a code.',
    'invalid_token' => 'This code is invalid or has expired.',
    'password_updated' => 'Your password was updated. Sign in with your new password.',
    'screens' => [
        'login' => [
            'title' => 'Sign in',
            'description' => 'Sign in to your administration panel.',
            'submit' => 'Sign in',
        ],
        'register' => [
            'title' => 'Create an account',
            'description' => 'Set up the first administrator account.',
            'submit' => 'Create account',
        ],
        'forgot' => [
            'title' => 'Forgot password',
            'description' => 'Enter your email address to receive a reset code.',
            'submit' => 'Send code',
        ],
        'reset' => [
            'title' => 'Reset password',
            'description' => 'Choose a new password for your account.',
            'submit' => 'Update password',
        ],
    ],
    'errors' => [
        '403' => [
            'title' => 'Forbidden',
            'description' => 'You do not have access to this page.',
        ],
        '404' => [
            'title' => 'Page not found',
            'description' => 'We could not find the requested page.',
        ],
        '419' => [
            'title' => 'Session expired',
            'description' => 'Open the form again and retry.',
        ],
        '429' => [
            'title' => 'Too many attempts',
            'description' => 'Wait a moment and try again.',
        ],
        '500' => [
            'title' => 'Server error',
            'description' => 'Something went wrong. Please try again shortly.',
        ],
        '503' => [
            'title' => 'Service unavailable',
            'description' => 'The service is temporarily unavailable.',
        ],
        'default' => [
            'title' => 'Something went wrong',
            'description' => 'The request could not be completed.',
        ],
    ],
];
