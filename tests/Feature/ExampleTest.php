<?php

use App\Models\Brand;
use App\Models\Channel;
use App\Models\Package;
use App\Models\PastProject;
use App\Models\Promotion;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the visitor home page defaults to Indonesian and renders database packages, visible h1, and faq schema', function () {
    $channelItem = Channel::query()->create(['total_channels' => 8]);
    Brand::query()->create(['name' => 'Hikvision']);

    $package = Package::query()->create([
        'name' => '8-Camera Analog Package',
        'slug' => '8-camera-analog-package',
        'channel_id' => $channelItem->id,
        'brands' => ['Hikvision', 'Dahua'],
        'price' => 6400000,
        'cameras' => '8 Units (Outdoor / Indoor)',
        'recorder_unit' => '8-Channel DVR',
        'storage' => '500GB Surveillance Hard Drive',
        'power_connectors' => 'Adapter/PSU + BNC + DC Jacks',
        'cable' => 'Free 80 Meters (10M / Camera)',
        'service' => 'Free Installation & Online Setup',
        'description_eng' => 'Complete 8CH CCTV package.',
        'description_ina' => 'Paket lengkap CCTV 8CH.',
    ]);

    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertSee('RV CCTV TECHNOLOGY')
        ->assertSee('PENAWARAN TERBAIK')
        ->assertSee('Beranda')
        ->assertSee('Paket CCTV')
        ->assertSee('Konsultasi Gratis')
        ->assertSee('Jasa Pasang &amp; Paket CCTV Murah Bergaransi di Bali', false)
        ->assertSee('Tanya Jawab Pasang CCTV di Bali')
        ->assertSee('English')
        ->assertSee('Indonesia')
        ->assertSee('8-Camera Analog Package')
        ->assertSee('Rp 6.400.000')
        ->assertSee('8 Units (Outdoor / Indoor)')
        ->assertSee('8-Channel DVR')
        ->assertSee('500GB Surveillance Hard Drive')
        ->assertSee('Adapter/PSU + BNC + DC Jacks')
        ->assertSee('Free 80 Meters (10M / Camera)')
        ->assertSee('Free Installation & Online Setup')
        ->assertSee('offer-card-image')
        ->assertSee('offer-full-img')
        ->assertSee('offer-wide-full-img')
        ->assertSee('application/ld+json', false)
        ->assertSee('LocalBusiness', false)
        ->assertSee('OfferCatalog', false)
        ->assertSee('FAQPage', false)
        ->assertSee('OpeningHoursSpecification', false)
        ->assertSee(route('packages.show', ['package' => $package->slug]), false)
        ->assertSee('<link rel="canonical" href="'.rtrim(url('/'), '/').'">', false);

    $indonesianQueryResponse = $this->get('/?lang=id');
    $indonesianQueryResponse->assertStatus(200)
        ->assertSee('Beranda')
        ->assertSee('<link rel="canonical" href="'.rtrim(url('/'), '/').'">', false);

    $englishResponse = $this->get('/?lang=en');
    $englishResponse->assertStatus(200)
        ->assertSee('TOP OFFERS')
        ->assertSee('CCTV Installation FAQ in Bali')
        ->assertSee('hreflang="id"', false)
        ->assertSee('hreflang="en"', false)
        ->assertSee('<link rel="canonical" href="'.route('home', ['lang' => 'en']).'">', false);
});

test('dedicated package and project detail pages render SEO metadata and structured data', function () {
    $channelItem = Channel::query()->create(['total_channels' => 4]);

    $package = Package::query()->create([
        'name' => 'Paket 4 Kamera Hikvision Bali',
        'slug' => 'paket-4-kamera-hikvision-bali',
        'channel_id' => $channelItem->id,
        'brands' => ['Hikvision'],
        'price' => 4200000,
        'cameras' => '4 Unit Kamera 2MP',
        'recorder_unit' => 'DVR 4 Channel',
        'storage' => 'HDD 500GB',
        'power_connectors' => 'PSU + BNC + DC',
        'cable' => 'Gratis 40 Meter',
        'service' => 'Gratis Instalasi & Setting HP',
        'description_ina' => '<p>Paket 4 kamera ideal untuk rumah dan vila di Bali.</p>',
        'description_eng' => '<p>4-camera package ideal for homes and villas in Bali.</p>',
    ]);

    $project = PastProject::query()->create([
        'title' => 'Instalasi CCTV Villa Canggu',
        'sub_title' => 'Canggu, Badung, Bali',
        'slug' => 'instalasi-cctv-villa-canggu',
        'description_ina' => '<p>Pemasangan 8 titik kamera ColorVu dengan pipa konduit rapi.</p>',
        'description_eng' => '<p>8-point ColorVu camera setup with concealed conduit routing.</p>',
    ]);

    $pkgUrl = route('packages.show', ['package' => $package->slug]);
    $pkgEnUrl = route('packages.show', ['package' => $package->slug, 'lang' => 'en']);

    $this->get($pkgUrl)
        ->assertStatus(200)
        ->assertSee('Paket 4 Kamera Hikvision Bali')
        ->assertSee('Rp 4.200.000')
        ->assertSee('BreadcrumbList', false)
        ->assertSee('"@type":"Product"', false)
        ->assertSee('<link rel="canonical" href="'.$pkgUrl.'">', false);

    $this->get($pkgEnUrl)
        ->assertStatus(200)
        ->assertSee('Package Specifications &amp; Inclusions', false)
        ->assertSee('<link rel="canonical" href="'.$pkgEnUrl.'">', false);

    $projUrl = route('projects.show', ['pastProject' => $project->slug]);
    $projEnUrl = route('projects.show', ['pastProject' => $project->slug, 'lang' => 'en']);

    $this->get($projUrl)
        ->assertStatus(200)
        ->assertSee('Instalasi CCTV Villa Canggu')
        ->assertSee('CANGGU, BADUNG, BALI')
        ->assertSee('BreadcrumbList', false)
        ->assertSee('"@type":"CreativeWork"', false)
        ->assertSee('<link rel="canonical" href="'.$projUrl.'">', false);

    $this->get($projEnUrl)
        ->assertStatus(200)
        ->assertSee('8-point ColorVu camera setup')
        ->assertSee('<link rel="canonical" href="'.$projEnUrl.'">', false);
});

test('the dynamic robots txt endpoint allows crawlers and uses an absolute sitemap url', function () {
    $response = $this->get('/robots.txt');

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee("User-agent: *\nAllow: /", false)
        ->assertSee('Disallow: /admin', false)
        ->assertSee('Sitemap: '.url('/sitemap.xml'), false);
});

test('the sitemap xml endpoint includes home, packages, and projects with reciprocal hreflang links', function () {
    $channelItem = Channel::query()->create(['total_channels' => 4]);

    $package = Package::query()->create([
        'name' => 'Paket 4CH Murah',
        'slug' => 'paket-4ch-murah',
        'channel_id' => $channelItem->id,
        'brands' => ['Dahua'],
        'price' => 3600000,
    ]);

    $project = PastProject::query()->create([
        'title' => 'Proyek CCTV Ubud',
        'sub_title' => 'Ubud, Gianyar',
        'slug' => 'proyek-cctv-ubud',
    ]);

    $baseUrl = rtrim(url('/'), '/');
    $enHomeUrl = route('home', ['lang' => 'en']);
    $pkgUrl = route('packages.show', ['package' => $package->slug]);
    $projUrl = route('projects.show', ['pastProject' => $project->slug]);

    $response = $this->get('/sitemap.xml');

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<urlset', false)
        ->assertSee("<loc>{$baseUrl}</loc>", false)
        ->assertSee("<loc>{$enHomeUrl}</loc>", false)
        ->assertSee("<loc>{$pkgUrl}</loc>", false)
        ->assertSee("<loc>{$projUrl}</loc>", false)
        ->assertSee('xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"', false)
        ->assertSee('images/promotions/promo-cctv-villa-bali-ip-camera.webp', false)
        ->assertSee('images/promotions/banner-promo-jasa-pasang-cctv-murah-bali.webp', false)
        ->assertSee('xmlns:video="http://www.google.com/schemas/sitemap-video/1.1"', false)
        ->assertSee('video/jasa-pasang-cctv-murah-bali-rv-cctv.mp4', false)
        ->assertSee('images/hero-pasang-cctv-murah-bali-poster.webp', false)
        ->assertDontSee('lang=id', false);

    $xml = simplexml_load_string($response->getContent());
    expect($xml)->not->toBeFalse()
        ->and(count($xml->url))->toBe(6);

    foreach ($xml->url as $urlEntry) {
        $links = $urlEntry->children('http://www.w3.org/1999/xhtml')->link;
        expect(count($links))->toBe(3);
    }
});

test('the home page renders google site verification meta tag when configured', function () {
    config()->set('seotools.meta.webmaster_tags.google', 'test-gsc-token-123');

    $this->get('/')
        ->assertStatus(200)
        ->assertSee('<meta name="google-site-verification" content="test-gsc-token-123">', false);
});

test('duplicate public front resource routes are not exposed', function () {
    $this->get('/front')->assertNotFound();
});

test('the login page returns a successful response and has noindex robots tag', function () {
    $response = $this->get('/login');

    $response->assertStatus(200)
        ->assertSee('noindex, nofollow', false);
});

test('the promotions section renders local WebP assets, contextual SEO markup, dimensions, and ImageObject structured data', function () {
    Promotion::query()->create([
        'sequence' => 1,
        'name' => 'Promo CCTV Vila Canggu',
        'slug' => 'promo-cctv-vila-canggu',
        'description_ina' => 'Diskon 15% paket IP Camera 8 channel untuk vila di Canggu.',
        'description_eng' => '15% off 8-channel IP Camera package for villas in Canggu.',
        'price' => 6500000,
    ]);

    $idResponse = $this->get('/');
    $idResponse->assertStatus(200)
        ->assertSee('Promo CCTV Vila Canggu')
        ->assertSee('Diskon 15% paket IP Camera 8 channel untuk vila di Canggu.')
        ->assertSee('Best Seller Bali Paket 4 Kamera CCTV ColorVu Full Color 24 Jam')
        ->assertSee('images/promotions/promo-cctv-villa-bali-ip-camera.webp', false)
        ->assertSee('images/promotions/promo-cctv-wireless-wifi-ezviz-bali.webp', false)
        ->assertSee('images/promotions/promo-cctv-colorvu-night-vision-bali.webp', false)
        ->assertSee('images/promotions/promo-cctv-kantor-toko-gudang-bali.webp', false)
        ->assertSee('images/promotions/banner-promo-jasa-pasang-cctv-murah-bali.webp', false)
        ->assertSee('width="1024" height="768"', false)
        ->assertSee('width="1024" height="396"', false)
        ->assertSee('<figcaption class="visually-hidden">', false)
        ->assertSee('"@type":"ImageObject"', false)
        ->assertSee('"@type":"VideoObject"', false)
        ->assertSee('video/jasa-pasang-cctv-murah-bali-rv-cctv.mp4', false)
        ->assertSee('images/hero-pasang-cctv-murah-bali-poster.webp', false)
        ->assertSee('property="og:video"', false);

    $enResponse = $this->get('/?lang=en');
    $enResponse->assertStatus(200)
        ->assertSee('15% off 8-channel IP Camera package for villas in Canggu.')
        ->assertSee('Bali Best Seller 4-Camera ColorVu 24/7 Full-Color Night Vision CCTV')
        ->assertSee('Exclusive Website Order Promo for Affordable Official-Warranty CCTV Installation in Bali');
});
