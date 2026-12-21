<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

return [
    'inertia' => env('SEO_TOOLS_INERTIA', false),
    'meta' => [
        'defaults' => [
            'title' => 'Eventra',
            'titleBefore' => false,
            'description' => 'Open-source organization event management, venue scheduling, and approval workflow system.',
            'separator' => ' — ',
            'keywords' => ['eventra', 'event management', 'venue scheduling', 'laravel'],
            'canonical' => false,
            'robots' => false,
        ],
        'webmaster_tags' => [
            'google' => null,
            'bing' => null,
            'alexa' => null,
            'pinterest' => null,
            'yandex' => null,
            'norton' => null,
        ],
        'add_notranslate_class' => false,
    ],
    'opengraph' => [
        'defaults' => [
            'title' => 'Eventra',
            'description' => 'Open-source organization event management, venue scheduling, and approval workflow system.',
            'url' => false,
            'type' => 'website',
            'site_name' => 'Eventra',
            'images' => [],
        ],
    ],
    'twitter' => [
        'defaults' => [
            'card' => 'summary_large_image',
        ],
    ],
    'json-ld' => [
        'defaults' => [
            'title' => 'Eventra',
            'description' => 'Open-source organization event management, venue scheduling, and approval workflow system.',
            'url' => false,
            'type' => 'WebPage',
            'images' => [],
        ],
    ],
];
