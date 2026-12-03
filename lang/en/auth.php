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
    'inactive' => 'Your account is currently inactive.',
    'login_success' => 'Logged in successfully.',
    'register_success' => 'Account created successfully.',
    'register_failed' => 'Could not create the account. Please try again later.',
    'logout_success' => 'Logged out successfully.',
    'logout_failed' => 'Could not log out. Please try again later.',
    'change_password_success' => 'Password updated successfully.',
    'change_password_logout_others' => 'Password updated and other devices logged out successfully.',
    'old_password_incorrect' => 'The current password is incorrect.',
    'change_password_failed' => 'Could not update password. Please try again later.',
    'login' => [
        'title' => 'Login',
        'subtitle' => 'Login with Modern',
        'email_placeholder' => 'Your Email',
        'password_placeholder' => 'Enter Password',
        'remember_me' => 'Remember Me',
        'forgot_password' => 'Forgot Password?',
        'button' => 'Login',
        'new_to_modern' => 'New to Modern?',
        'register_button' => 'Register',
    ],
    'register' => [
        'title' => 'Create Account',
        'name_label' => 'Name*',
        'name_placeholder' => 'First Name',
        'email_label' => 'Email*',
        'email_placeholder' => 'user@example.com',
        'phone_label' => 'Phone*',
        'phone_placeholder' => '+1xxxxxxxxx',
        'password_label' => 'Password*',
        'password_placeholder' => '********',
        'password_confirm_label' => 'Confirm Password*',
        'agree_terms' => 'I agree to all terms and conditions in',
        'shop_name' => 'ShopUs.',
        'button' => 'Create an Account',
        'already_have_account' => 'Already have an account?',
        'login_link' => 'Log In',
    ],

    'validation' => [
        'email_required' => 'Please enter your email address.',
        'password_required' => 'Please enter your password.',
    ],
    // password reset
    'recover_title' => 'Recover Password',
    'send_link_msg' => 'We will send you a link to reset your password.',
    'email_placeholder' => 'Your Email Address',
    'recover_btn' => 'Recover Password',
    'login_link' => 'Login',
    'new_account_msg' => 'New to Modern?',
    'create_account_link' => 'Create Account',
    'reset' => 'Your password has been reset.',
    'sent' => 'We have emailed your password reset link.',
    'throttled' => 'Please wait before retrying.',
    'token' => 'This password reset token is invalid.',
    'user' => "We can't find a user with that email address.",
    'reset_title' => 'Set New Password',
    'reset_msg' => 'Enter your new password.',
    'password_placeholder' => 'New Password',
    'password_confirm_placeholder' => 'Confirm New Password',
    'reset_btn' => 'Save Password',
    'email_sent_if_exists'=>'We have sent you a link to reset your password if it exists.',
    'otp_errors'=>'OTP is invalid or expired.',
    'password_reset_success'=>'Password reset successfully.',
];
