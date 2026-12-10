<?php

/**
 * @see https://github.com/artesaos/seotools
 */

return [
    'inertia' => env('SEO_TOOLS_INERTIA', false),
    'meta' => [
        /*
         * The default configurations to be used by the meta generator.
         */
        'defaults' => [
            'title' => 'RV CCTV Bali | Paket Pasang CCTV Murah & Sistem Security Terbaik di Bali',
            'titleBefore' => false,
            'description' => 'Jasa pasang & distributor resmi paket CCTV murah di Bali (Denpasar, Badung, Canggu, Seminyak, Ubud, Gianyar, Tabanan). Solusi sistem kamera security rumah, vila & bisnis 2, 4, 8, 16 Channel Hikvision, Dahua, HiLook & Ezviz bergaransi resmi.',
            'separator' => ' | ',
            'keywords' => [
                'cctv',
                'bali',
                'murah',
                'security',
                'pasang cctv bali',
                'paket cctv murah bali',
                'cctv security bali',
                'jual cctv murah bali',
                'instalasi cctv denpasar',
                'cctv hikvision bali',
                'cctv dahua bali',
                'kamera security vila bali',
            ],
            'canonical' => 'current',
            'robots' => 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1',
        ],
        /*
         * Webmaster tags are always added.
         */
        'webmaster_tags' => [
            'google' => env('GOOGLE_SITE_VERIFICATION'),
            'bing' => null,
            'alexa' => null,
            'pinterest' => null,
            'yandex' => null,
            'norton' => null,
        ],

        'add_notranslate_class' => false,
    ],
    'opengraph' => [
        /*
         * The default configurations to be used by the opengraph generator.
         */
        'defaults' => [
            'title' => 'RV CCTV Bali | Paket Pasang CCTV Murah & Sistem Security Terbaik di Bali',
            'description' => 'Jasa pasang & distributor resmi paket CCTV murah di Bali (Denpasar, Badung, Canggu, Seminyak, Ubud, Gianyar, Tabanan). Solusi sistem kamera security rumah, vila & bisnis bergaransi resmi.',
            'url' => null,
            'type' => 'website',
            'site_name' => 'RV CCTV TECHNOLOGY BALI',
            'images' => [],
        ],
    ],
    'twitter' => [
        /*
         * The default values to be used by the twitter cards generator.
         */
        'defaults' => [
            'card' => 'summary_large_image',
            'site' => '@rvcctvbali',
        ],
    ],
    'json-ld' => [
        /*
         * The default configurations to be used by the json-ld generator.
         */
        'defaults' => [
            'title' => 'RV CCTV Bali | Paket Pasang CCTV Murah & Sistem Security Terbaik di Bali',
            'description' => 'Jasa pasang & distributor resmi paket CCTV murah di Bali (Denpasar, Badung, Canggu, Seminyak, Ubud, Gianyar, Tabanan). Solusi sistem kamera security rumah, vila & bisnis bergaransi resmi.',
            'url' => 'current',
            'type' => 'LocalBusiness',
            'images' => [],
        ],
    ],
];
