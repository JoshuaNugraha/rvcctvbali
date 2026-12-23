@php
  $isId = ($currentLang ?? 'id') === 'id';

  $addressContent = (array) ($addressSetting?->content ?? []);
  $formattedAddress = implode(', ', array_filter([
      $addressContent['street'] ?? null,
      $addressContent['city'] ?? null,
      $addressContent['province'] ?? null,
      $addressContent['postal_code'] ?? null,
      $addressContent['country'] ?? null,
  ]));
  if (empty($formattedAddress)) {
      $formattedAddress = 'Jl. By Pass Ngurah Rai No. 128, Denpasar Selatan, Bali 80222, Indonesia';
  }

  $phoneContent = (array) ($phoneSetting?->content ?? []);
  $displayPhone = $phoneContent['phone_number'] ?? '+62 878-5513-0070';
  $rawDigitsPhone = preg_replace('/[^0-9]/', '', $displayPhone) ?: '6287855130070';

  $baseUrl = rtrim(url('/'), '/');
  $idUrl = route('areas.show', ['serviceArea' => $serviceArea->slug]);
  $enUrl = route('areas.show', ['serviceArea' => $serviceArea->slug, 'lang' => 'en']);
  $canonicalUrl = $isId ? $idUrl : $enUrl;
  $homeUrl = $isId ? $baseUrl : route('home', ['lang' => 'en']);
  $ogImageUrl = asset('images/hero-pasang-cctv-murah-bali-poster.webp');

  $subAreas = is_array($serviceArea->sub_areas) && count($serviceArea->sub_areas) > 0
      ? array_values($serviceArea->sub_areas)
      : [$serviceArea->name];
  $subAreasText = implode(', ', $subAreas);

  $areaHeadline = $isId
      ? ($serviceArea->headline_ina ?: "Jasa Pasang & Paket CCTV {$serviceArea->name} Murah Bergaransi — RV CCTV Bali")
      : ($serviceArea->headline_eng ?: "CCTV Installation {$serviceArea->name} Bali — Official Warranty | RV CCTV Bali");

  $seoTitle = $isId
      ? ($serviceArea->meta_title_ina ?: "Pasang CCTV {$serviceArea->name} Murah Bergaransi | RV CCTV Bali")
      : ($serviceArea->meta_title_eng ?: "CCTV Installation {$serviceArea->name} Bali | RV CCTV Bali");

  $areaDescriptionHtml = $isId
      ? ($serviceArea->description_ina ?: $serviceArea->description_eng)
      : ($serviceArea->description_eng ?: $serviceArea->description_ina);
  $areaDescriptionPlain = trim(strip_tags((string) $areaDescriptionHtml));

  $seoDescription = $isId
      ? ($serviceArea->meta_description_ina ?: ($areaDescriptionPlain !== '' ? \Illuminate\Support\Str::limit($areaDescriptionPlain, 155) : "Jasa pasang CCTV {$serviceArea->name} ({$subAreasText}) oleh RV CCTV Bali. Paket 2, 4, 8, 16 Channel Hikvision, Dahua, HiLook & Ezviz bergaransi resmi 2 tahun."))
      : ($serviceArea->meta_description_eng ?: ($areaDescriptionPlain !== '' ? \Illuminate\Support\Str::limit($areaDescriptionPlain, 155) : "Professional CCTV installation in {$serviceArea->name} ({$subAreasText}) by RV CCTV Bali. Official 2-year warranty packages ready to install."));

  $seoKeywords = implode(', ', array_filter([
      'rv cctv bali',
      'rvcctvbali',
      'cctv bali',
      'cctv ' . strtolower($serviceArea->name),
      'pasang cctv ' . strtolower($serviceArea->name),
      'jasa pasang cctv ' . strtolower($serviceArea->name),
      'paket cctv ' . strtolower($serviceArea->name),
      'hikvision ' . strtolower($serviceArea->name),
      'dahua ' . strtolower($serviceArea->name),
      strtolower($subAreasText),
  ]));

  $propertyTypesText = $isId
      ? ($serviceArea->property_types_ina ?: 'Villa, Rumah Tinggal, Hotel, Toko, Kantor & Gudang')
      : ($serviceArea->property_types_eng ?: 'Villas, Private Homes, Hotels, Shops, Offices & Warehouses');
  $technicalFocusText = $isId
      ? ($serviceArea->technical_focus_ina ?: 'Kamera IP67 Tahan Cuaca, ColorVu Malam & Instalasi Pipa Konduit Rapi')
      : ($serviceArea->technical_focus_eng ?: 'IP67 Weatherproof Cameras, ColorVu Night Vision & Concealed Conduit Wiring');
  $responseTimeText = $isId
      ? ($serviceArea->response_time_ina ?: 'Gratis Survei Lokasi & Penjadwalan Cepat Tim Teknisi Bali')
      : ($serviceArea->response_time_eng ?: 'Free On-Site Survey & Rapid Local Bali Technician Dispatch');

  $areaFaqs = $serviceArea->resolvedFaqs($isId);

  $areaServedPlaces = collect([$serviceArea->name, ...$subAreas])
      ->map(fn (string $place): string => trim($place))
      ->filter()
      ->unique()
      ->values()
      ->map(fn (string $place): array => [
          '@type' => 'Place',
          'name' => $place . ', Bali',
      ])
      ->all();

  $packageOffersSchema = [];
  foreach ($packageList as $pkg) {
      $pkgUrl = $isId
          ? route('packages.show', ['package' => $pkg->slug])
          : route('packages.show', ['package' => $pkg->slug, 'lang' => 'en']);
      $packageOffersSchema[] = [
          '@type' => 'Offer',
          'name' => $pkg->name . " ({$serviceArea->name})",
          'price' => (float) $pkg->price,
          'priceCurrency' => 'IDR',
          'availability' => 'https://schema.org/InStock',
          'url' => $pkgUrl,
      ];
  }

  $schemaFaqEntities = array_map(
      fn (array $faq): array => [
          '@type' => 'Question',
          'name' => $faq['q'],
          'acceptedAnswer' => [
              '@type' => 'Answer',
              'text' => $faq['a'],
          ],
      ],
      $areaFaqs
  );

  $serviceSchema = [
      '@type' => 'Service',
      'name' => $isId
          ? "Jasa Pasang CCTV {$serviceArea->name} - RV CCTV Bali"
          : "CCTV Installation Service in {$serviceArea->name} - RV CCTV Bali",
      'description' => $seoDescription,
      'serviceType' => 'CCTV & Security Systems Installation',
      'url' => $canonicalUrl,
      'provider' => [
          '@type' => ['LocalBusiness', 'HomeAndConstructionBusiness'],
          '@id' => $baseUrl . '/#organization',
          'name' => 'RV CCTV Bali',
          'url' => $baseUrl,
          'telephone' => $displayPhone,
          'address' => [
              '@type' => 'PostalAddress',
              'streetAddress' => $addressContent['street'] ?? 'Jl. By Pass Ngurah Rai No. 128',
              'addressLocality' => $addressContent['city'] ?? 'Denpasar',
              'addressRegion' => $addressContent['province'] ?? 'Bali',
              'postalCode' => $addressContent['postal_code'] ?? '80222',
              'addressCountry' => 'ID',
          ],
      ],
      'areaServed' => $areaServedPlaces,
  ];

  if ($packageOffersSchema !== []) {
      $serviceSchema['hasOfferCatalog'] = [
          '@type' => 'OfferCatalog',
          'name' => $isId ? "Paket Pasang CCTV {$serviceArea->name}" : "CCTV Packages in {$serviceArea->name}",
          'itemListElement' => $packageOffersSchema,
      ];
  }

  $jsonLdGraph = [
      '@context' => 'https://schema.org',
      '@graph' => [
          [
              '@type' => 'BreadcrumbList',
              'itemListElement' => [
                  [
                      '@type' => 'ListItem',
                      'position' => 1,
                      'name' => $isId ? 'Beranda' : 'Home',
                      'item' => $homeUrl,
                  ],
                  [
                      '@type' => 'ListItem',
                      'position' => 2,
                      'name' => $isId ? 'Area Layanan CCTV Bali' : 'Bali CCTV Service Areas',
                      'item' => $homeUrl . '#service-areas',
                  ],
                  [
                      '@type' => 'ListItem',
                      'position' => 3,
                      'name' => 'CCTV ' . $serviceArea->name,
                      'item' => $canonicalUrl,
                  ],
              ],
          ],
          $serviceSchema,
          [
              '@type' => 'FAQPage',
              'mainEntity' => $schemaFaqEntities,
          ],
      ],
  ];
@endphp
<!DOCTYPE html>
<html lang="{{ $isId ? 'id' : 'en' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $seoTitle }}</title>
  <meta name="description" content="{{ $seoDescription }}">
  <meta name="keywords" content="{{ $seoKeywords }}">
  <meta name="author" content="RV CCTV TECHNOLOGY BALI">
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
  @if(config('seotools.meta.webmaster_tags.google'))
  <meta name="google-site-verification" content="{{ config('seotools.meta.webmaster_tags.google') }}">
  @endif

  <meta name="geo.region" content="ID-BA">
  <meta name="geo.placename" content="{{ $serviceArea->name }}, Bali">

  <link rel="canonical" href="{{ $canonicalUrl }}">
  <link rel="alternate" hreflang="id" href="{{ $idUrl }}">
  <link rel="alternate" hreflang="en" href="{{ $enUrl }}">
  <link rel="alternate" hreflang="x-default" href="{{ $idUrl }}">
  <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="RV CCTV Bali">
  <meta property="og:title" content="{{ $seoTitle }}">
  <meta property="og:description" content="{{ $seoDescription }}">
  <meta property="og:url" content="{{ $canonicalUrl }}">
  <meta property="og:image" content="{{ $ogImageUrl }}">
  <meta property="og:image:width" content="1280">
  <meta property="og:image:height" content="720">
  <meta property="og:locale" content="{{ $isId ? 'id_ID' : 'en_US' }}">
  <meta property="og:locale:alternate" content="{{ $isId ? 'en_US' : 'id_ID' }}">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $seoTitle }}">
  <meta name="twitter:description" content="{{ $seoDescription }}">
  <meta name="twitter:image" content="{{ $ogImageUrl }}">

  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
  <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon-64.png') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}">

  <script type="application/ld+json">{!! json_encode($jsonLdGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</head>
<body data-active-lang="{{ $currentLang ?? 'id' }}" data-wa-phone="{{ $rawDigitsPhone }}">

  <header class="main-navbar sticky-top">
    <div class="container">
      <nav class="navbar navbar-expand-lg p-0" aria-label="Main Navigation">
        <a class="brand-logo-wrap" href="{{ $homeUrl }}" title="RV CCTV Bali">
          <img src="{{ asset('logo.png') }}" alt="RV CCTV Bali Logo" class="navbar-logo-img" width="150" height="44">
        </a>

        <div class="ms-auto d-flex flex-wrap align-items-center gap-2 detail-nav-actions">
          <a href="{{ $homeUrl }}#list-paket" class="nav-pill-link text-decoration-none">
            {{ $isId ? '← Paket CCTV' : '← Packages' }}
          </a>
          <div class="lang-switcher-pills" role="group" aria-label="Language Switcher">
            <a href="{{ $idUrl }}" class="lang-switch-btn {{ $isId ? 'active' : '' }}">Indonesia</a>
            <a href="{{ $enUrl }}" class="lang-switch-btn {{ !$isId ? 'active' : '' }}">English</a>
          </div>
          <button
            type="button"
            class="btn-nav-consult"
            data-bs-toggle="modal"
            data-bs-target="#waOrderModal"
            data-pkg-name="{{ $isId ? 'Konsultasi & Survei Gratis CCTV ' . $serviceArea->name : 'Free Consultation & Survey CCTV ' . $serviceArea->name }}"
            data-pkg-area="{{ $serviceArea->name }}"
          >
            {{ $isId ? 'Survei Gratis' : 'Free Survey' }}
          </button>
        </div>
      </nav>
    </div>
  </header>

  <nav class="detail-breadcrumb-bar" aria-label="Breadcrumb">
    <div class="container">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ $homeUrl }}" class="text-decoration-none text-muted">{{ $isId ? 'Beranda' : 'Home' }}</a></li>
        <li class="breadcrumb-item"><a href="{{ $homeUrl }}#service-areas" class="text-decoration-none text-muted">{{ $isId ? 'Area Layanan Bali' : 'Bali Service Areas' }}</a></li>
        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">CCTV {{ $serviceArea->name }}</li>
      </ol>
    </div>
  </nav>

  <main class="py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-8">
          <article class="detail-spec-card h-100">
            <span class="badge bg-brand-soft font-mono-tech mb-2">
              RV CCTV BALI • {{ strtoupper($serviceArea->region_label ?: $serviceArea->name . ', BALI') }}
            </span>
            <h1 class="h2 fw-bolder mb-3">{{ $areaHeadline }}</h1>

            <div class="mb-4">
              <div class="small fw-bold text-uppercase text-muted mb-2">
                {{ $isId ? "Cakupan Wilayah {$serviceArea->name} & Sekitarnya:" : "Covered Locations in {$serviceArea->name}:" }}
              </div>
              <div class="d-flex flex-wrap gap-1">
                @foreach($subAreas as $subArea)
                  <span class="bali-area-chip">{{ $subArea }}</span>
                @endforeach
              </div>
            </div>

            <div class="text-muted lh-lg mb-4">
              @if($areaDescriptionHtml)
                {!! $areaDescriptionHtml !!}
              @else
                <p>
                  {{ $isId
                    ? "RV CCTV Bali melayani jasa pasang dan penjualan paket CCTV resmi Hikvision, Dahua, HiLook, dan Ezviz untuk wilayah {$serviceArea->name} ({$subAreasText}) dengan gratis survei lokasi, instalasi rapi, setting pantau HP, dan garansi resmi 2 tahun."
                    : "RV CCTV Bali provides official Hikvision, Dahua, HiLook, and Ezviz CCTV packages and neat installation across {$serviceArea->name} ({$subAreasText}) with free site survey, smartphone setup, and a 2-year official warranty." }}
                </p>
              @endif
            </div>

            <div class="row g-3 pt-3 border-top">
              <div class="col-md-4">
                <div class="about-card-feature h-100">
                  <h2 class="h6 fw-bold mb-1">{{ $isId ? 'Properti yang Dilayani' : 'Properties Served' }}</h2>
                  <p class="small text-muted mb-0">{{ $propertyTypesText }}</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="about-card-feature h-100">
                  <h2 class="h6 fw-bold mb-1">{{ $isId ? 'Rekomendasi Teknis' : 'Technical Focus' }}</h2>
                  <p class="small text-muted mb-0">{{ $technicalFocusText }}</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="about-card-feature h-100">
                  <h2 class="h6 fw-bold mb-1">{{ $isId ? 'Respon & Survei' : 'Survey & Dispatch' }}</h2>
                  <p class="small text-muted mb-0">{{ $responseTimeText }}</p>
                </div>
              </div>
            </div>
          </article>
        </div>

        <div class="col-lg-4">
          <div class="detail-spec-card h-100 d-flex flex-column justify-content-between">
            <div>
              <span class="badge bg-brand-red font-mono-tech mb-2">
                {{ $isId ? 'GRATIS SURVEI LOKASI' : 'FREE ON-SITE SURVEY' }}
              </span>
              <h2 class="h4 fw-bolder mb-2">
                {{ $isId ? "Pasang CCTV Area {$serviceArea->name}" : "Install CCTV in {$serviceArea->name}" }}
              </h2>
              <p class="small text-muted mb-4">
                {{ $isId
                  ? "Jadwalkan survei gratis atau konsultasi kebutuhan kamera untuk properti Anda di {$serviceArea->name}. Unit 100% original bergaransi resmi 2 tahun."
                  : "Book a free site survey or consultation for your property in {$serviceArea->name}. 100% original hardware backed by a 2-year official warranty." }}
              </p>

              <ul class="pkg-spec-list mb-4">
                <li><span class="text-muted">{{ $isId ? 'Merk Resmi' : 'Official Brands' }}</span> <strong>Hikvision, Dahua, HiLook, EZVIZ</strong></li>
                <li><span class="text-muted">{{ $isId ? 'Garansi Resmi' : 'Official Warranty' }}</span> <strong>{{ $isId ? '2 Tahun Unit & Jasa' : '2 Years Hardware & Support' }}</strong></li>
                <li><span class="text-muted">{{ $isId ? 'Monitoring HP' : 'Mobile Remote View' }}</span> <strong>iOS &amp; Android 24/7</strong></li>
                <li><span class="text-muted">{{ $isId ? 'Showroom Bali' : 'Bali Showroom' }}</span> <strong>Denpasar Selatan</strong></li>
              </ul>
            </div>

            <div>
              <button
                type="button"
                class="btn-crimson-pill w-100 mb-2"
                data-bs-toggle="modal"
                data-bs-target="#waOrderModal"
                data-pkg-name="{{ $isId ? 'Konsultasi & Survei Gratis CCTV ' . $serviceArea->name : 'Free Survey & Quote CCTV ' . $serviceArea->name }}"
                data-pkg-area="{{ $serviceArea->name }}"
              >
                {{ $isId ? "Konsultasi WhatsApp ({$serviceArea->name})" : "WhatsApp Consultation ({$serviceArea->name})" }}
              </button>
              <a href="#area-packages" class="btn btn-outline-dark w-100 rounded-pill fw-semibold btn-sm py-2">
                {{ $isId ? 'Lihat Harga Paket CCTV →' : 'View Package Pricelist →' }}
              </a>
              <div class="small text-muted border-top pt-3 mt-3">
                <div><strong>{{ $isId ? 'Alamat Showroom:' : 'Showroom Address:' }}</strong> {{ $formattedAddress }}</div>
                <div class="mt-1"><strong>WhatsApp:</strong> <a href="https://wa.me/{{ $rawDigitsPhone }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">{{ $displayPhone }}</a></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      @if($packageList->count() > 0)
        <section id="area-packages" class="mt-5" aria-labelledby="area-packages-heading">
          <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
              <h2 id="area-packages-heading" class="h4 fw-bolder mb-1">
                {{ $isId ? "Paket Pasang CCTV Populer untuk Area {$serviceArea->name}" : "Popular CCTV Packages Available in {$serviceArea->name}" }}
              </h2>
              <p class="small text-muted mb-0">
                {{ $isId
                  ? "Sudah termasuk kamera, DVR/NVR, HDD surveillance, kabel, instalasi teknisi lokal ke {$serviceArea->name}, dan setting HP."
                  : "Includes cameras, DVR/NVR, surveillance HDD, cabling, local technician installation in {$serviceArea->name}, and mobile app setup." }}
              </p>
            </div>
            <a href="{{ $homeUrl }}#list-paket" class="top-offers-link">
              {{ $isId ? 'Bandingkan Semua Paket' : 'Compare All Packages' }}
            </a>
          </div>

          <div class="row g-3">
            @foreach($packageList as $pkg)
              @php
                $pkgUrl = $isId
                    ? route('packages.show', ['package' => $pkg->slug])
                    : route('packages.show', ['package' => $pkg->slug, 'lang' => 'en']);
                $formattedPrice = 'Rp ' . number_format((float) $pkg->price, 0, ',', '.');
                $brandsLabel = is_array($pkg->brands) && count($pkg->brands) > 0 ? implode(', ', $pkg->brands) : 'Official';
              @endphp
              <div class="col-md-6 col-lg-4">
                <div class="detail-spec-card h-100 d-flex flex-column justify-content-between p-4">
                  <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                      <span class="badge bg-brand-soft font-mono-tech">
                        {{ $pkg->channel?->total_channels ? $pkg->channel->total_channels . 'CH' : 'PKG' }} • {{ $brandsLabel }}
                      </span>
                      <span class="small text-muted">{{ $serviceArea->name }}</span>
                    </div>
                    <h3 class="h5 fw-bold mb-2">
                      <a href="{{ $pkgUrl }}" class="text-dark text-decoration-none pkg-detail-title-link">{{ $pkg->name }}</a>
                    </h3>
                    <div class="fw-bolder fs-4 text-brand-red mb-3">{{ $formattedPrice }}</div>
                    <ul class="pkg-spec-list mb-3">
                      <li><span class="text-muted">{{ $isId ? 'Kamera' : 'Cameras' }}</span> <strong>{{ $pkg->cameras ?: '-' }}</strong></li>
                      <li><span class="text-muted">{{ $isId ? 'Penyimpanan' : 'Storage' }}</span> <strong>{{ $pkg->storage ?: '-' }}</strong></li>
                      <li><span class="text-muted">{{ $isId ? 'Kabel' : 'Cable' }}</span> <strong>{{ $pkg->cable ?: '-' }}</strong></li>
                    </ul>
                  </div>
                  <div class="d-flex flex-column gap-2">
                    <button
                      type="button"
                      class="btn-crimson-pill w-100 btn-sm py-2"
                      data-bs-toggle="modal"
                      data-bs-target="#waOrderModal"
                      data-pkg-name="{{ $pkg->name }} ({{ $serviceArea->name }}) - {{ $formattedPrice }}"
                      data-pkg-area="{{ $serviceArea->name }}"
                    >
                      {{ $isId ? "Pesan untuk {$serviceArea->name}" : "Order for {$serviceArea->name}" }}
                    </button>
                    <a href="{{ $pkgUrl }}" class="btn btn-link btn-sm text-decoration-none text-muted fw-semibold">
                      {{ $isId ? 'Detail & Spesifikasi →' : 'Package Specifications →' }}
                    </a>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </section>
      @endif

      @if($pastProjectList->count() > 0)
        <section class="mt-5" aria-labelledby="area-projects-heading">
          <h2 id="area-projects-heading" class="h4 fw-bolder mb-3">
            {{ $isId ? 'Portofolio Instalasi RV CCTV di Bali' : 'Recent RV CCTV Bali Installations' }}
          </h2>
          <div class="row g-3">
            @foreach($pastProjectList as $proj)
              @php
                $projUrl = $isId
                    ? route('projects.show', ['pastProject' => $proj->slug])
                    : route('projects.show', ['pastProject' => $proj->slug, 'lang' => 'en']);
              @endphp
              <div class="col-md-4">
                <a href="{{ $projUrl }}" class="detail-spec-card d-block text-decoration-none text-dark h-100 p-4">
                  <span class="badge bg-brand-soft font-mono-tech mb-2">{{ strtoupper($proj->sub_title ?: 'BALI') }}</span>
                  <h3 class="h6 fw-bold mb-2">{{ $proj->title }}</h3>
                  <div class="small text-muted">{{ $isId ? 'Lihat studi kasus instalasi →' : 'View installation case study →' }}</div>
                </a>
              </div>
            @endforeach
          </div>
        </section>
      @endif

      @if(count($areaFaqs) > 0)
        <section id="area-faq" class="mt-5" aria-labelledby="area-faq-heading">
          <h2 id="area-faq-heading" class="h4 fw-bolder mb-3">
            {{ $isId ? "Pertanyaan Umum Pasang CCTV {$serviceArea->name}" : "CCTV Installation FAQ for {$serviceArea->name}" }}
          </h2>
          <div class="accordion faq-accordion" id="areaFaqAccordion">
            @foreach($areaFaqs as $faqIdx => $faqItem)
              <div class="accordion-item faq-accordion-item">
                <h3 class="accordion-header" id="areaFaqHeading{{ $faqIdx }}">
                  <button
                    class="accordion-button {{ $faqIdx > 0 ? 'collapsed' : '' }}"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#areaFaqCollapse{{ $faqIdx }}"
                    aria-expanded="{{ $faqIdx === 0 ? 'true' : 'false' }}"
                    aria-controls="areaFaqCollapse{{ $faqIdx }}"
                  >
                    {{ $faqItem['q'] }}
                  </button>
                </h3>
                <div
                  id="areaFaqCollapse{{ $faqIdx }}"
                  class="accordion-collapse collapse {{ $faqIdx === 0 ? 'show' : '' }}"
                  aria-labelledby="areaFaqHeading{{ $faqIdx }}"
                  data-bs-parent="#areaFaqAccordion"
                >
                  <div class="accordion-body text-muted">
                    {{ $faqItem['a'] }}
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </section>
      @endif

      @if($otherAreas->count() > 0)
        <section class="mt-5 pt-4 border-top" aria-labelledby="other-areas-heading">
          <h2 id="other-areas-heading" class="h5 fw-bolder mb-3">
            {{ $isId ? 'Area Layanan Pasang CCTV Bali Lainnya' : 'Other CCTV Service Areas in Bali' }}
          </h2>
          <div class="d-flex flex-wrap gap-2">
            @foreach($otherAreas as $otherArea)
              @php
                $otherAreaUrl = $isId
                    ? route('areas.show', ['serviceArea' => $otherArea->slug])
                    : route('areas.show', ['serviceArea' => $otherArea->slug, 'lang' => 'en']);
              @endphp
              <a href="{{ $otherAreaUrl }}" class="bali-area-chip text-decoration-none">
                CCTV {{ $otherArea->name }}
              </a>
            @endforeach
          </div>
        </section>
      @endif
    </div>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-center small gap-2">
        <span>&copy; 2026 RV CCTV TECHNOLOGY BALI • {{ $formattedAddress }}</span>
        <a href="{{ $homeUrl }}" class="text-white text-decoration-none">{{ $isId ? 'Kembali ke Beranda →' : 'Back to Home →' }}</a>
      </div>
    </div>
  </footer>

  <div class="wa-floating-wrapper">
    <button
      type="button"
      class="wa-floating-btn"
      data-bs-toggle="modal"
      data-bs-target="#waOrderModal"
      data-pkg-name="{{ $isId ? 'Konsultasi CCTV Area ' . $serviceArea->name : 'CCTV Inquiry in ' . $serviceArea->name }}"
      data-pkg-area="{{ $serviceArea->name }}"
    >
      <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 4.984L2 22l5.188-1.359c1.453.797 3.109 1.219 4.843 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.641-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.312.609-.391.813-.391.203 0 .406.016.578.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.406-.469.547-.156.156-.313.328-.141.625.172.297.766 1.266 1.641 2.047 1.125 1.016 2.078 1.328 2.375 1.484.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.156.266.094 1.703.813 1.984.953.281.141.469.219.547.344.078.125.078.734-.172 1.438z"/>
      </svg>
      <span>{{ $isId ? 'Chat WhatsApp' : 'Chat WhatsApp' }}</span>
    </button>
  </div>

  <div class="modal fade" id="waOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
        <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
          <div>
            <span class="badge bg-brand-soft font-mono-tech mb-1">
              {{ $isId ? 'RV CCTV TECHNOLOGY • RESPON CEPAT' : 'RV CCTV TECHNOLOGY • FAST RESPONSE' }}
            </span>
            <h4 class="modal-title fw-bolder">
              {{ $isId ? 'Konsultasi & Pemesanan Paket' : 'Consultation & Package Order' }}
            </h4>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body px-4 pb-4">
          <form id="waQuickForm">
            <x-honeypot />
            <div class="mb-3">
              <label class="form-label small fw-bold text-muted">{{ $isId ? 'Paket / Layanan yang Dipilih' : 'Selected Package / Service' }}</label>
              <input type="text" id="modalPkgInput" class="form-control bg-light fw-bold" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold text-muted">{{ $isId ? 'Nama Anda' : 'Your Name' }}</label>
              <input type="text" id="modalUserName" class="form-control" placeholder="{{ $isId ? 'cth., Wayan Pratama' : 'e.g., Wayan Pratama' }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold text-muted">{{ $isId ? 'Area Lokasi di Bali' : 'Location Area in Bali' }}</label>
              <input type="text" id="modalArea" class="form-control" value="{{ $serviceArea->name }}" placeholder="{{ $isId ? 'cth., Uluwatu / Denpasar / Canggu' : 'e.g., Uluwatu / Denpasar / Canggu' }}">
            </div>
            <button type="submit" class="btn-crimson-pill w-100 py-3 mt-2">
              {{ $isId ? 'Kirim ke WhatsApp Sekarang →' : 'Send to WhatsApp Now →' }}
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/front.js') }}?v={{ filemtime(public_path('js/front.js')) }}"></script>
</body>
</html>
