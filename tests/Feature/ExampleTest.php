<?php

use App\Models\Brand;
use App\Models\Channel;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the visitor home page returns a successful response and renders database packages', function () {
    $channelItem = Channel::query()->create(['total_channels' => 8]);
    Brand::query()->create(['name' => 'Hikvision']);

    Package::query()->create([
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
        ->assertSee('TOP OFFERS')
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
        ->assertSee('<link rel="canonical" href="'.rtrim(url('/'), '/').'">', false);

    $indonesianResponse = $this->get('/?lang=id');
    $indonesianResponse->assertStatus(200)
        ->assertSee('Beranda')
        ->assertSee('Paket CCTV')
        ->assertSee('Konsultasi Gratis')
        ->assertSee('cctv, bali, murah, security', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('LocalBusiness', false)
        ->assertSee('OfferCatalog', false)
        ->assertSee('hreflang="id"', false)
        ->assertSee('hreflang="en"', false)
        ->assertSee('<link rel="canonical" href="'.route('home', ['lang' => 'id']).'">', false);

    $englishQueryResponse = $this->get('/?lang=en');
    $englishQueryResponse->assertStatus(200)
        ->assertSee('<link rel="canonical" href="'.rtrim(url('/'), '/').'">', false);
});

test('the dynamic robots txt endpoint allows crawlers and uses an absolute sitemap url', function () {
    $response = $this->get('/robots.txt');

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee("User-agent: *\nAllow: /", false)
        ->assertSee('Disallow: /admin', false)
        ->assertSee('Sitemap: '.route('sitemap'), false);
});

test('the sitemap xml endpoint returns valid xml with reciprocal hreflang links', function () {
    $baseUrl = rtrim(url('/'), '/');
    $idUrl = route('home', ['lang' => 'id']);

    $response = $this->get('/sitemap.xml');

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<urlset', false)
        ->assertSee("<loc>{$baseUrl}</loc>", false)
        ->assertSee("<loc>{$idUrl}</loc>", false)
        ->assertDontSee('lang=en', false);

    $xml = simplexml_load_string($response->getContent());
    expect($xml)->not->toBeFalse()
        ->and(count($xml->url))->toBe(2);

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
