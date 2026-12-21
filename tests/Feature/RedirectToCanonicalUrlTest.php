<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('non-canonical host, insecure http, and index php requests redirect permanently with 301', function (string $incomingUrl, string $expectedLocation) {
    config()->set('app.force_canonical_url', true);

    $response = $this->get($incomingUrl);

    $response->assertStatus(301)
        ->assertRedirect($expectedLocation);
    $this->assertDatabaseCount('visitors', 0);
})->with([
    'https www root' => ['https://www.rvcctvbali.com/', 'https://rvcctvbali.com/'],
    'https www with query' => ['https://www.rvcctvbali.com/?lang=en', 'https://rvcctvbali.com/?lang=en'],
    'https www sitemap' => ['https://www.rvcctvbali.com/sitemap.xml', 'https://rvcctvbali.com/sitemap.xml'],
    'https www robots' => ['https://www.rvcctvbali.com/robots.txt', 'https://rvcctvbali.com/robots.txt'],
    'http bare domain' => ['http://rvcctvbali.com/', 'https://rvcctvbali.com/'],
    'http www single hop' => ['http://www.rvcctvbali.com/sitemap.xml', 'https://rvcctvbali.com/sitemap.xml'],
    'https index php root' => ['https://rvcctvbali.com/index.php', 'https://rvcctvbali.com/'],
    'https index php with query' => ['https://rvcctvbali.com/index.php?lang=en', 'https://rvcctvbali.com/?lang=en'],
    'http www index php single hop' => ['http://www.rvcctvbali.com/index.php?lang=en', 'https://rvcctvbali.com/?lang=en'],
]);

test('non-get requests to non-canonical host return 308 permanent redirect', function () {
    config()->set('app.force_canonical_url', true);

    $response = $this->post('https://www.rvcctvbali.com/login', [
        'login' => 'admin',
        'password' => 'secret',
    ]);

    $response->assertStatus(308)
        ->assertRedirect('https://rvcctvbali.com/login');
});

test('canonical non-www https requests succeed and emit non-www https canonical and sitemap urls', function () {
    config()->set('app.force_canonical_url', true);

    $homeResponse = $this->get('https://rvcctvbali.com/');

    $homeResponse->assertOk()
        ->assertSee('<link rel="canonical" href="https://rvcctvbali.com">', false)
        ->assertSee('<link rel="alternate" hreflang="id" href="https://rvcctvbali.com">', false)
        ->assertSee('<link rel="sitemap" type="application/xml" title="Sitemap" href="https://rvcctvbali.com/sitemap.xml">', false);

    $robotsResponse = $this->get('https://rvcctvbali.com/robots.txt');

    $robotsResponse->assertOk()
        ->assertSee('Sitemap: https://rvcctvbali.com/sitemap.xml', false);
});

test('proxied https requests with x-forwarded-proto header do not redirect loop and generate https canonical urls', function () {
    config()->set('app.force_canonical_url', true);

    $response = $this->withHeaders([
        'X-Forwarded-Proto' => 'https, http',
    ])->get('http://rvcctvbali.com/');

    $response->assertOk()
        ->assertSee('<link rel="canonical" href="https://rvcctvbali.com">', false);
});

test('local development hosts and well-known validation paths are not redirected', function (string $url) {
    config()->set('app.force_canonical_url', true);

    $response = $this->get($url);

    expect($response->getStatusCode())->not->toBeIn([301, 308]);
})->with([
    'localhost' => ['http://localhost/'],
    'ipv4 loopback' => ['http://127.0.0.1/'],
    'laragon test domain' => ['http://rvcctvbali.test/'],
    'acme challenge path' => ['http://www.rvcctvbali.com/.well-known/acme-challenge/test-token'],
]);

test('canonical redirect stays disabled by default in testing environment', function () {
    config()->set('app.force_canonical_url', null);

    $response = $this->get('http://www.rvcctvbali.com/robots.txt');

    $response->assertOk();
});
