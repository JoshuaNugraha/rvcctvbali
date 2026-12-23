<?php

use App\Models\Channel;
use App\Models\Package;
use App\Models\PastProject;
use App\Models\ServiceArea;
use App\Models\User;
use Database\Seeders\ServiceAreaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public service area page renders localized SEO metadata, structured data, packages, and cross-links', function () {
    $channelItem = Channel::query()->create(['total_channels' => 4]);

    $package = Package::query()->create([
        'name' => 'Paket 4 Kamera Hikvision Uluwatu',
        'slug' => 'paket-4-kamera-hikvision-uluwatu',
        'channel_id' => $channelItem->id,
        'brands' => ['Hikvision'],
        'price' => 4200000,
        'cameras' => '4 Unit Kamera IP67',
        'storage' => '1TB HDD',
        'cable' => 'Gratis 40 Meter',
    ]);

    $project = PastProject::query()->create([
        'title' => 'Villa Cliffside Security',
        'sub_title' => 'Uluwatu, Bali',
        'slug' => 'villa-cliffside-security',
    ]);

    $uluwatu = ServiceArea::query()->create([
        'sequence' => 1,
        'name' => 'Uluwatu',
        'slug' => 'uluwatu',
        'region_label' => 'Bali Selatan • Bukit Peninsula',
        'sub_areas' => ['Pecatu', 'Ungasan', 'Bingin'],
        'headline_ina' => 'Jasa Pasang & Paket CCTV Uluwatu Murah Bergaransi — RV CCTV Bali',
        'headline_eng' => 'CCTV Installation Uluwatu Bali — Official Warranty | RV CCTV Bali',
        'meta_title_ina' => 'Pasang CCTV Uluwatu Murah Bergaransi | RV CCTV Bali',
        'meta_title_eng' => 'CCTV Installation Uluwatu & Pecatu Bali | RV CCTV Bali',
        'meta_description_ina' => 'Pasang CCTV Uluwatu, Pecatu & Ungasan tahan korosi garam laut garansi resmi 2 tahun.',
        'meta_description_eng' => 'Weatherproof CCTV installation in Uluwatu, Pecatu & Ungasan with 2-year warranty.',
        'property_types_ina' => 'Villa Tebing & Resort',
        'property_types_eng' => 'Cliffside Villas & Resorts',
        'technical_focus_ina' => 'Kamera IP67 Anti-Korosi',
        'technical_focus_eng' => 'Salt-Air Resistant IP67 Cameras',
        'response_time_ina' => 'Survei Area Bukit Gratis',
        'response_time_eng' => 'Free Bukit Area Survey',
        'description_ina' => '<p>Layanan khusus pemasangan kamera CCTV untuk villa tebing di Uluwatu.</p>',
        'description_eng' => '<p>Specialized CCTV installation for cliffside villas in Uluwatu.</p>',
        'faqs_ina' => [
            ['q' => 'Apakah tahan udara pantai Uluwatu?', 'a' => 'Ya, memakai kamera outdoor IP67.'],
        ],
        'faqs_eng' => [
            ['q' => 'Are cameras weatherproof for Uluwatu cliffs?', 'a' => 'Yes, using IP67 outdoor housings.'],
        ],
        'is_active' => true,
    ]);

    $canggu = ServiceArea::query()->create([
        'sequence' => 2,
        'name' => 'Canggu',
        'slug' => 'canggu',
        'is_active' => true,
    ]);

    $idUrl = route('areas.show', ['serviceArea' => $uluwatu->slug]);
    $enUrl = route('areas.show', ['serviceArea' => $uluwatu->slug, 'lang' => 'en']);

    $idResponse = $this->get($idUrl);
    $idResponse->assertStatus(200)
        ->assertSee('<title>Pasang CCTV Uluwatu Murah Bergaransi | RV CCTV Bali</title>', false)
        ->assertSee('<meta name="geo.placename" content="Uluwatu, Bali">', false)
        ->assertSee('Jasa Pasang &amp; Paket CCTV Uluwatu Murah Bergaransi', false)
        ->assertSee('Pecatu')
        ->assertSee('Ungasan')
        ->assertSee('Bingin')
        ->assertSee('Paket 4 Kamera Hikvision Uluwatu')
        ->assertSee(route('packages.show', ['package' => $package->slug]), false)
        ->assertSee(route('projects.show', ['pastProject' => $project->slug]), false)
        ->assertSee(route('areas.show', ['serviceArea' => $canggu->slug]), false)
        ->assertSee('Apakah tahan udara pantai Uluwatu?')
        ->assertSee('BreadcrumbList', false)
        ->assertSee('"@type":"Service"', false)
        ->assertSee('"@type":"FAQPage"', false)
        ->assertSee('<link rel="canonical" href="'.$idUrl.'">', false)
        ->assertSee('<link rel="alternate" hreflang="en" href="'.$enUrl.'">', false);

    $enResponse = $this->get($enUrl);
    $enResponse->assertStatus(200)
        ->assertSee('<title>CCTV Installation Uluwatu &amp; Pecatu Bali | RV CCTV Bali</title>', false)
        ->assertSee('Are cameras weatherproof for Uluwatu cliffs?')
        ->assertSee('<link rel="canonical" href="'.$enUrl.'">', false);
});

test('inactive service area returns 404 and is omitted from sitemap and public links', function () {
    $activeArea = ServiceArea::query()->create([
        'sequence' => 1,
        'name' => 'Uluwatu',
        'slug' => 'uluwatu',
        'is_active' => true,
    ]);

    $hiddenArea = ServiceArea::query()->create([
        'sequence' => 2,
        'name' => 'Kintamani',
        'slug' => 'kintamani',
        'is_active' => false,
    ]);

    $this->get(route('areas.show', ['serviceArea' => $hiddenArea->slug]))
        ->assertNotFound();

    $sitemapResponse = $this->get('/sitemap.xml');
    $sitemapResponse->assertOk()
        ->assertSee(route('areas.show', ['serviceArea' => $activeArea->slug]), false)
        ->assertSee(route('areas.show', ['serviceArea' => $activeArea->slug, 'lang' => 'en']), false)
        ->assertSee('<priority>0.9</priority>', false)
        ->assertDontSee('/cctv-kintamani', false);

    $this->get('/')
        ->assertOk()
        ->assertSee(route('areas.show', ['serviceArea' => $activeArea->slug]), false)
        ->assertDontSee('/cctv-kintamani', false);
});

test('seeder populates major Bali areas including Uluwatu and links them from home, package, and project pages', function () {
    $this->seed(ServiceAreaSeeder::class);

    expect(ServiceArea::query()->count())->toBe(16);

    $uluwatuUrl = route('areas.show', ['serviceArea' => 'uluwatu']);
    $denpasarUrl = route('areas.show', ['serviceArea' => 'denpasar']);
    $singarajaUrl = route('areas.show', ['serviceArea' => 'singaraja']);

    $this->get('/')
        ->assertOk()
        ->assertSee($uluwatuUrl, false)
        ->assertSee($denpasarUrl, false)
        ->assertSee($singarajaUrl, false)
        ->assertSee('Uluwatu, Bali');

    $this->get($uluwatuUrl)
        ->assertOk()
        ->assertSee('Pecatu')
        ->assertSee('Labuan Sait');

    $channelItem = Channel::query()->create(['total_channels' => 4]);
    $package = Package::query()->create([
        'name' => 'Paket 4CH Bali',
        'slug' => 'paket-4ch-bali',
        'channel_id' => $channelItem->id,
        'brands' => ['Dahua'],
        'price' => 3600000,
    ]);
    $project = PastProject::query()->create([
        'title' => 'Villa Project Uluwatu',
        'sub_title' => 'Uluwatu, Bali',
        'slug' => 'villa-project-uluwatu',
    ]);

    $this->get(route('packages.show', ['package' => $package->slug]))
        ->assertOk()
        ->assertSee($uluwatuUrl, false);

    $this->get(route('projects.show', ['pastProject' => $project->slug]))
        ->assertOk()
        ->assertSee($uluwatuUrl, false);
});

test('authenticated admin can perform full CRUD on service areas with slug normalization and validation', function () {
    $this->get('/admin/service-areas')->assertRedirect(route('login'));

    $adminUser = User::where('username', 'admin')->first();
    $this->actingAs($adminUser);

    $this->get('/admin/service-areas')
        ->assertOk()
        ->assertSee('service-areas-table');

    $this->get('/admin/service-areas/create')
        ->assertOk()
        ->assertSee('Service Area Information Form')
        ->assertSee('tinymce-editor');

    // Validation requires name
    $this->post('/admin/service-areas', ['name' => ''])
        ->assertSessionHasErrors('name');

    // Create with redundant "cctv-" prefix in slug input — should normalize to "uluwatu"
    $this->post('/admin/service-areas', [
        'name' => 'Uluwatu',
        'slug' => 'cctv-uluwatu',
        'sequence' => 1,
        'region_label' => 'Bali Selatan',
        'sub_areas_text' => 'Uluwatu, Pecatu, Ungasan, Pecatu',
        'headline_ina' => 'Jasa Pasang CCTV Uluwatu — RV CCTV Bali',
        'description_ina' => '<p>Instalasi CCTV villa di Uluwatu.</p>',
        'faqs_ina' => [
            ['q' => 'Tanya 1?', 'a' => 'Jawab 1.'],
            ['q' => '', 'a' => ''],
        ],
        'is_active' => '1',
    ])->assertRedirect('/admin/service-areas');

    $createdArea = ServiceArea::where('slug', 'uluwatu')->firstOrFail();
    expect($createdArea->sub_areas)->toBe(['Uluwatu', 'Pecatu', 'Ungasan'])
        ->and($createdArea->faqs_ina)->toBe([['q' => 'Tanya 1?', 'a' => 'Jawab 1.']])
        ->and($createdArea->is_active)->toBeTrue();

    // Duplicate slug validation
    $this->post('/admin/service-areas', [
        'name' => 'Uluwatu Duplicate',
        'slug' => 'uluwatu',
    ])->assertSessionHasErrors('slug');

    // Edit & update
    $this->get("/admin/service-areas/{$createdArea->id}/edit")
        ->assertOk()
        ->assertSee('Service Area Details');

    $this->put("/admin/service-areas/{$createdArea->id}", [
        'name' => 'Uluwatu & Pecatu',
        'slug' => 'uluwatu',
        'sequence' => 2,
        'sub_areas_text' => 'Uluwatu, Pecatu, Bingin',
        'is_active' => '0',
    ])->assertRedirect('/admin/service-areas');

    $createdArea->refresh();
    expect($createdArea->name)->toBe('Uluwatu & Pecatu')
        ->and($createdArea->is_active)->toBeFalse();

    // Delete
    $this->delete("/admin/service-areas/{$createdArea->id}")
        ->assertRedirect('/admin/service-areas');

    $this->assertDatabaseMissing('service_areas', ['id' => $createdArea->id]);
});

test('non-canonical host redirects to canonical https url for service area pages', function () {
    config()->set('app.force_canonical_url', true);

    ServiceArea::query()->create([
        'name' => 'Uluwatu',
        'slug' => 'uluwatu',
        'is_active' => true,
    ]);

    $this->get('https://www.rvcctvbali.com/cctv-uluwatu')
        ->assertStatus(301)
        ->assertRedirect('https://rvcctvbali.com/cctv-uluwatu');
});
