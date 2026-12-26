<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'beautyfly' => [
        'sms_driver' => env('SMS_DRIVER', 'log'),
        'sms_api_key' => env('SMS_GATEWAY_API_KEY'),
        'sms_sender_id' => env('SMS_GATEWAY_SENDER_ID'),
        'whatsapp_driver' => env('WHATSAPP_DRIVER', 'log'),
        'meta_whatsapp_token' => env('META_WHATSAPP_TOKEN'),
        'meta_whatsapp_phone_number_id' => env('META_WHATSAPP_PHONE_NUMBER_ID'),
        'meta_whatsapp_business_account_id' => env('META_WHATSAPP_BUSINESS_ACCOUNT_ID'),
        'meta_graph_version' => env('META_GRAPH_VERSION'),
        'whatsapp_template_language' => env('WHATSAPP_TEMPLATE_LANGUAGE', 'bn'),
        'whatsapp_template_parameter_format' => env('WHATSAPP_TEMPLATE_PARAMETER_FORMAT', 'named'),
        'whatsapp_templates' => [
            'booking_confirmation' => env('WHATSAPP_TEMPLATE_BOOKING_CONFIRMATION'),
            'reminder_24h' => env('WHATSAPP_TEMPLATE_REMINDER_24H'),
            'same_day_reminder' => env('WHATSAPP_TEMPLATE_SAME_DAY_REMINDER'),
            'next_session_due' => env('WHATSAPP_TEMPLATE_NEXT_SESSION_DUE'),
            'overdue_follow_up' => env('WHATSAPP_TEMPLATE_OVERDUE_FOLLOW_UP'),
            'cancel_notice' => env('WHATSAPP_TEMPLATE_CANCEL_NOTICE'),
            'reschedule_notice' => env('WHATSAPP_TEMPLATE_RESCHEDULE_NOTICE'),
        ],
    ],

];
