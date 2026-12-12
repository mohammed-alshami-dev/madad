<?php

// Front-end CSS files in public/css/madad/, loaded in this order by front/app.blade.php.
return [
    'css' => [
        'tokens', 'base', 'rtl', 'pages',
        'header-top', 'header-brand', 'header-nav',
        'hero', 'hero-controls', 'hero-trust', 'hero-responsive',
        'campaign-card', 'campaign-page', 'donate-panel', 'amount-picker', 'donate-form', 'payment-method', 'page-header', 'palette', 'accents',
    ],

    // Front-end JS files in public/js/, loaded (deferred, in order) in the <head>.
    'js' => ['vendor/turbo', 'turbo-setup', 'amount-picker', 'campaign-gallery', 'main'],
];
