<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Analytics Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration file contains settings for various analytics
    | and tracking services including Google Analytics, Facebook Pixel,
    | Hotjar, and custom tracking systems.
    |
    */

    'google_analytics_id' => env('GOOGLE_ANALYTICS_ID', null),
    'gtm_id' => env('GTM_ID', null),
    'facebook_pixel_id' => env('FACEBOOK_PIXEL_ID', null),
    'hotjar_id' => env('HOTJAR_ID', null),

    'custom_tracking' => [
        'enabled' => env('CUSTOM_ANALYTICS_ENABLED', true),
        'endpoint' => '/api/analytics/track',
        'batch_size' => env('ANALYTICS_BATCH_SIZE', 10),
        'flush_interval' => env('ANALYTICS_FLUSH_INTERVAL', 30), // seconds
    ],

    'events' => [
        // Page view events
        'page_view' => [
            'track' => true,
            'providers' => ['google', 'facebook', 'custom'],
        ],

        // User engagement events
        'user_engagement' => [
            'track' => true,
            'providers' => ['google', 'custom'],
            'actions' => [
                'scroll_depth',
                'time_on_page',
                'outbound_link_click',
                'file_download',
                'video_play',
                'video_complete',
            ],
        ],

        // News interaction events
        'news_interaction' => [
            'track' => true,
            'providers' => ['google', 'custom'],
            'actions' => [
                'news_view',
                'news_share',
                'news_comment',
                'news_like',
                'news_bookmark',
            ],
        ],

        // Search events
        'search' => [
            'track' => true,
            'providers' => ['google', 'custom'],
        ],

        // Form submission events
        'form_submission' => [
            'track' => true,
            'providers' => ['google', 'facebook', 'custom'],
            'forms' => [
                'contact',
                'newsletter',
                'registration',
                'login',
            ],
        ],

        // Conversion events
        'conversion' => [
            'track' => true,
            'providers' => ['google', 'facebook', 'custom'],
            'events' => [
                'lead_generation',
                'newsletter_signup',
                'contact_form_submit',
                'event_registration',
            ],
        ],
    ],

    'dimensions' => [
        'user_type' => [
            'description' => 'Type of user (student, teacher, parent, public)',
            'scope' => 'user',
        ],
        'content_category' => [
            'description' => 'Category of content being viewed',
            'scope' => 'hit',
        ],
        'author_type' => [
            'description' => 'Type of content author',
            'scope' => 'hit',
        ],
    ],

    'metrics' => [
        'reading_time' => [
            'description' => 'Time spent reading content in seconds',
            'scope' => 'hit',
        ],
        'engagement_score' => [
            'description' => 'User engagement score (0-100)',
            'scope' => 'hit',
        ],
    ],

    'privacy' => [
        'anonymize_ip' => env('ANALYTICS_ANONYMIZE_IP', true),
        'cookie_consent_required' => env('ANALYTICS_COOKIE_CONSENT', false),
        'respect_do_not_track' => env('ANALYTICS_RESPECT_DNT', true),
        'data_retention_days' => env('ANALYTICS_DATA_RETENTION', 365),
    ],

    'debug' => [
        'enabled' => env('ANALYTICS_DEBUG', false),
        'console_log' => env('ANALYTICS_CONSOLE_LOG', false),
        'track_local' => env('ANALYTICS_TRACK_LOCAL', false),
    ],

    'exclusions' => [
        'ip_addresses' => explode(',', env('ANALYTICS_EXCLUDE_IPS', '')),
        'user_agents' => [
            'bot',
            'crawler',
            'spider',
            'scraper',
        ],
        'paths' => [
            'admin/*',
            'api/*',
            'debugbar/*',
        ],
    ],

    'sampling' => [
        'enabled' => env('ANALYTICS_SAMPLING_ENABLED', false),
        'rate' => env('ANALYTICS_SAMPLING_RATE', 10), // 10% sampling
    ],

    'reporting' => [
        'dashboard_url' => env('ANALYTICS_DASHBOARD_URL'),
        'reports' => [
            'daily_summary' => true,
            'weekly_report' => true,
            'monthly_report' => true,
            'custom_events' => true,
        ],
        'email_notifications' => [
            'enabled' => env('ANALYTICS_EMAIL_NOTIFICATIONS', false),
            'recipients' => explode(',', env('ANALYTICS_EMAIL_RECIPIENTS', '')),
        ],
    ],
];
