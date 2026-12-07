<?php

/*
 * Settings the admin can edit from the dashboard. Each group is a card on the
 * settings page. "translatable" fields are stored per language as key_ar / key_en;
 * when a field is left empty the site falls back to the default text in lang/{ar,en}/front.php.
 */
return [
    'contact' => [
        'call_us' => ['type' => 'text', 'dir' => 'ltr'],
        'email' => ['type' => 'email'],
        'address' => ['type' => 'text', 'translatable' => true],
    ],
    'social' => [
        'facebook' => ['type' => 'url'],
        'twitter' => ['type' => 'url'],
        'instagram' => ['type' => 'url'],
        'youtube' => ['type' => 'url'],
    ],
    'identity' => [
        'site_logo' => ['type' => 'image'],
        'about_image' => ['type' => 'image'],
    ],
    'about' => [
        'about_title' => ['type' => 'text', 'translatable' => true],
        'about_description' => ['type' => 'textarea', 'translatable' => true],
        'mission_title' => ['type' => 'text', 'translatable' => true],
        'mission_content' => ['type' => 'textarea', 'translatable' => true],
    ],
    'sections' => [
        'service_title' => ['type' => 'text', 'translatable' => true],
        'service_description' => ['type' => 'textarea', 'translatable' => true],
        'feature_title' => ['type' => 'text', 'translatable' => true],
        'feature_description' => ['type' => 'textarea', 'translatable' => true],
        'donation_title' => ['type' => 'text', 'translatable' => true],
        'banner_title' => ['type' => 'text', 'translatable' => true],
        'banner_description' => ['type' => 'textarea', 'translatable' => true],
        'event_title' => ['type' => 'text', 'translatable' => true],
        'donate_title' => ['type' => 'text', 'translatable' => true],
        'donate_description' => ['type' => 'textarea', 'translatable' => true],
        'team_title' => ['type' => 'text', 'translatable' => true],
        'testimonial_title' => ['type' => 'text', 'translatable' => true],
        'testimonial_description' => ['type' => 'textarea', 'translatable' => true],
        'subscribe_title' => ['type' => 'text', 'translatable' => true],
    ],
];
