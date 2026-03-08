<?php

return [
    // Auth and user
    'user_registered' => 'User registered successfully',
    'user_not_found' => 'User not found',
    'user_not_verified' => 'User is not verified',
    'login_successful' => 'Login successful',
    'logout_successful' => 'Logout successful',
    'invalid_credentials' => 'Invalid Credentials',
    'operation_successful' => 'Operation successful',
    'something_went_wrong' => 'Something went wrong',
    'forgot_password_otp_sent' => 'Forgot password OTP sent successfully',
    'forgot_password_otp_verified' => 'Forgot password OTP verified successfully',
    'forgot_password_changed' => 'Forgot password changed successfully',
    'invalid_old_password' => 'Invalid old password',
    'password_changed' => 'Password changed successfully',
    'account_deleted_successfully' => 'Account deleted successfully',
    'account_deletion_disabled' => 'Account deletion is currently disabled',

    // Admin/User access
    'unauthorized_admin' => 'Unauthorized Admin',
    'unauthorized_user' => 'Unauthorized User',
    'user_not_admin' => 'User is not an admin',
    'unauthorized_verified' => 'Unauthorized Verified',
    'cannot_create_contract_with_admin' => 'Cannot create contract with admin',

    // OTP
    'otp_sent' => 'OTP sent successfully',
    'invalid_otp' => 'Invalid OTP',
    'otp_verified' => 'OTP verified successfully',

    // Locale
    'please_set_the_accept_language_header' => 'Please set the Accept-Language header',
    'unauthorized_x_api_token' => 'Unauthorized (X-API-TOKEN)',

    // Phone Number
    'phone_number_exists' => 'Phone number exists',
    'phone_number_not_exists' => 'Phone number not exists',

    // ID
    'invalid_id' => 'Invalid ID',
    'id_already_confirmed' => 'ID already confirmed',
    'user_must_be_18_or_older' => 'User must be 18 years old or older',

    // Change Phone
    'change_phone_otp_sent' => 'Change phone OTP sent successfully',
    'change_phone_otp_verified' => 'Change phone OTP verified successfully',
    'change_phone_changed' => 'Change phone changed successfully',

    // Policy
    'policy_not_agreed' => 'Policy not agreed',

    // Certificate
    'certificate_created' => 'Certificate created successfully',
    'certificate_already_requested' => 'Certificate already requested',
    'requests_fetched' => 'Requests fetched successfully',
    'contract_certificate_created' => 'Contract certificate created successfully',
    'contract_certificate_already_requested' => 'Contract certificate already requested',
    'certificate_request_in_process' => 'Certificate request is in process. You will be notified once it is ready after payment.',
    'contract_certificate_request_in_process' => 'Contract certificate request is in process. You will be notified once it is ready after payment.',
    'contract_certificate_already_paid' => 'Contract certificate already paid',

    // Translation
    'translation_updated' => 'Translation updated successfully',
    'translation_created' => 'Translation created successfully',

    // Contract
    'contract_not_found' => 'Contract not found',
    'contract_expired' => 'Contract has expired',
    'contract_accepted' => 'Contract accepted successfully',
    'contract_declined' => 'Contract declined successfully',
    'contract_already_terminated' => 'Contract already terminated',
    'contract_already_terminated_by_both_parties' => 'Contract already terminated by both parties',
    'contract_already_terminated_by_owner' => 'Contract already terminated by owner',
    'contract_already_terminated_by_tenant' => 'Contract already terminated by tenant',
    'duration_not_compatible_with_payment_term' => 'Contract duration is not compatible with payment term',
    'cannot_create_contract_with_yourself' => 'Cannot create contract with yourself',
    'tenant_not_verified' => 'Tenant is not verified',
    'cannot_decide_own_termination_request' => 'Cannot decide on your own termination request',
    'contract_not_pending' => 'Contract is not pending and cannot be cancelled',
    'contract_cancelled' => 'Contract cancelled successfully',

    // Payment
    'payment_not_found' => 'Payment not found',
    'payment_amount_exceeds_remaining' => 'Payment amount exceeds remaining amount',
    'payment_paid' => 'Payment paid successfully',




    // SMS Messages
    'otp_message' => 'Your verification code is: :otp',
    'contract_created_owner_sms' => 'Contract created successfully',
    'contract_created_tenant_sms' => 'A new contract has been created for you',
    'certificate_link_msg' => 'Certificate created successfully. Link: :link',
    'contract_certificate_link_msg' => 'Contract certificate created successfully. Link: :link',

    // Notifications
    'notifications' => [
        'welcome' => [
            'title' => 'Welcome to Musaddaq!',
            'body' => 'We are glad to have you with us.',
        ],
        'new_contract_proposal' => [
            'title' => 'New Contract Proposal',
            'body' => 'You have received a new contract proposal.',
        ],
        'contract_accepted' => [
            'title' => 'Contract Accepted',
            'body' => 'Your contract has been accepted.',
        ],
        'contract_declined' => [
            'title' => 'Contract Declined',
            'body' => 'Your contract proposal has been declined.',
        ],
        'contract_termination_request' => [
            'title' => 'Termination Request',
            'body' => 'A contract termination has been requested.',
        ],
        'contract_terminated' => [
            'title' => 'Contract Terminated',
            'body' => 'The contract has been terminated.',
        ],
        'payment_due_reminder' => [
            'title' => 'Payment Due Reminder',
            'body' => 'Reminder: Your payment is due in 5 days.',
        ],
        'payment_overdue' => [
            'title' => 'Payment Overdue',
            'body' => 'Your payment is overdue.',
        ],
        'payment_received_tenant' => [
            'title' => 'Payment Successful',
            'body' => 'Your payment was successful!',
        ],
        'payment_received_owner' => [
            'title' => 'Payment Received',
            'body' => 'You have received a payment.',
        ],
        'certificate_ready' => [
            'title' => 'Certificate Ready',
            'body' => 'Your certificate is ready.',
        ],
        'contract_certificate_ready' => [
            'title' => 'Contract Certificate Ready',
            'body' => 'Your contract certificate is ready.',
        ],
        'contract_created' => [
            'title' => 'Contract Created',
            'body' => 'Your contract has been created successfully.',
        ],
    ],
];
