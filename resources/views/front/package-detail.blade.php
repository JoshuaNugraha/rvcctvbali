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
  $idUrl = route('packages.show', ['package' => $package->slug]);
  $enUrl = route('packages.show', ['package' => $package->slug, 'lang' => 'en']);
  $canonicalUrl = $isId ? $idUrl : $enUrl;
  $homeUrl = $isId ? $baseUrl : route('home', ['lang' => 'en']);
  $ogImageUrl = asset('images/hero-pasang-cctv-murah-bali-poster.webp');

  $totalChannels = $package->channel?->total_channels ?? 0;
  $channelLabel = $totalChannels ? $totalChannels . ' Channel' : 'CCTV';
  $packageBrands = is_array($package->brands) ? array_values($package->brands) : [];
  $brandsText = count($packageBrands) > 0 ? implode(', ', $packageBrands) : 'Hikvision, Dahua, HiLook';
  $formattedPrice = 'Rp ' . number_format((float) $package->price, 0, ',', '.');
  $pkgDescriptionHtml = $isId
      ? ($package->description_ina ?: $package->description_eng)
      : ($package->description_eng ?: $package->description_ina);
  $pkgDescriptionPlain = trim(strip_tags((string) $pkgDescriptionHtml));

  $seoTitle = $isId
      ? "{$package->name} ({$channelLabel}) - Harga Pasang CCTV Bali | RV CCTV Technology"
      : "{$package->name} ({$channelLabel}) - CCTV Installation Package Bali | RV CCTV Technology";
  $seoDescription = $pkgDescriptionPlain !== ''
      ? \Illuminate\Support\Str::limit($pkgDescriptionPlain, 155)
      : ($isId
          ? "Paket {$package->name} harga {$formattedPrice} siap pasang di Bali ({$brandsText}). Termasuk kamera, DVR, hard disk, kabel, instalasi & garansi resmi."
          : "{$package->name} package at {$formattedPrice} ready to install across Bali ({$brandsText}). Includes cameras, DVR, hard drive, cabling, installation & official warranty.");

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
                      'name' => $isId ? 'Paket CCTV Bali' : 'Bali CCTV Packages',
                      'item' => $homeUrl . '#list-paket',
                  ],
                  [
                      '@type' => 'ListItem',
                      'position' => 3,
                      'name' => $package->name,
                      'item' => $canonicalUrl,
                  ],
              ],
          ],
          [
              '@type' => 'Product',
              'name' => $package->name . ' - CCTV Bali',
              'description' => $seoDescription,
              'image' => $ogImageUrl,
              'sku' => $package->slug,
              'category' => 'CCTV & Security Systems',
              'brand' => [
                  '@type' => 'Brand',
                  'name' => $packageBrands[0] ?? 'RV CCTV Technology Bali',
              ],
              'offers' => [
                  '@type' => 'Offer',
                  'url' => $canonicalUrl,
                  'priceCurrency' => 'IDR',
                  'price' => (float) $package->price,
                  'availability' => 'https://schema.org/InStock',
                  'seller' => [
                      '@type' => 'LocalBusiness',
                      '@id' => $baseUrl . '/#organization',
                      'name' => 'RV CCTV TECHNOLOGY BALI',
                  ],
              ],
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
  <meta name="keywords" content="rvcctvbali, rvcctv, rv cctv bali, cctv solution bali, hikvision bali, dahua bali, hilook bali, ezviz bali, {{ strtolower($package->name) }}, paket cctv bali">
  <meta name="author" content="RV CCTV TECHNOLOGY BALI">
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
  @if(config('seotools.meta.webmaster_tags.google'))
  <meta name="google-site-verification" content="{{ config('seotools.meta.webmaster_tags.google') }}">
  @endif

  <link rel="canonical" href="{{ $canonicalUrl }}">
  <link rel="alternate" hreflang="id" href="{{ $idUrl }}">
  <link rel="alternate" hreflang="en" href="{{ $enUrl }}">
  <link rel="alternate" hreflang="x-default" href="{{ $idUrl }}">
  <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">

  <meta property="og:type" content="product">
  <meta property="og:site_name" content="RV CCTV TECHNOLOGY BALI">
  <meta property="og:title" content="{{ $seoTitle }}">
  <meta property="og:description" content="{{ $seoDescription }}">
  <meta property="og:url" content="{{ $canonicalUrl }}">
  <meta property="og:image" content="{{ $ogImageUrl }}">
  <meta property="og:locale" content="{{ $isId ? 'id_ID' : 'en_US' }}">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $seoTitle }}">
  <meta name="twitter:description" content="{{ $seoDescription }}">
  <meta name="twitter:image" content="{{ $ogImageUrl }}">

  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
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
        <a class="brand-logo-wrap" href="{{ $homeUrl }}" title="RV CCTV Technology Bali">
          <img src="{{ asset('logo.png') }}" alt="RV CCTV Technology Bali Logo" class="navbar-logo-img" width="150" height="44">
        </a>

        <div class="ms-auto d-flex flex-wrap align-items-center gap-2 detail-nav-actions">
          <a href="{{ $homeUrl }}#list-paket" class="nav-pill-link text-decoration-none">
            {{ $isId ? '← Semua Paket' : '← All Packages' }}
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
            data-pkg-name="{{ $package->name }} - {{ $formattedPrice }} ({{ $isId ? 'Harga Spesial Website' : 'Special Website Order Price' }})"
          >
            {{ $isId ? 'Pesan Sekarang' : 'Order Now' }}
          </button>
        </div>
      </nav>
    </div>
  </header>

  <nav class="detail-breadcrumb-bar" aria-label="Breadcrumb">
    <div class="container">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ $homeUrl }}" class="text-decoration-none text-muted">{{ $isId ? 'Beranda' : 'Home' }}</a></li>
        <li class="breadcrumb-item"><a href="{{ $homeUrl }}#list-paket" class="text-decoration-none text-muted">{{ $isId ? 'Paket CCTV Bali' : 'Bali CCTV Packages' }}</a></li>
        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">{{ $package->name }}</li>
      </ol>
    </div>
  </nav>

  <main class="py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="detail-spec-card">
            <span class="badge bg-brand-soft font-mono-tech mb-2">
              {{ $totalChannels ? "{$totalChannels} CHANNEL" : 'PAKET CCTV' }} • {{ $isId ? 'SIAP PASANG BALI' : 'READY TO INSTALL BALI' }}
            </span>
            <h1 class="h2 fw-bolder mb-2">{{ $package->name }}</h1>
            <p class="text-muted mb-4">
              {{ $isId
                ? "Pilihan paket pasang CCTV murah & bergaransi resmi di Bali untuk merk {$brandsText}."
                : "Affordable ready-to-install CCTV package with official warranty in Bali for {$brandsText}." }}
            </p>

            @if(count($packageBrands) > 0)
              <div class="mb-4">
                <div class="small fw-bold text-uppercase text-muted mb-2">{{ $isId ? 'Pilihan Merk Tersedia:' : 'Available Brands:' }}</div>
                <div class="d-flex flex-wrap gap-2">
                  @foreach($packageBrands as $brandName)
                    <span class="bali-area-chip">{{ $brandName }}</span>
                  @endforeach
                </div>
              </div>
            @endif

            <h2 class="h5 fw-bold mb-3">{{ $isId ? 'Spesifikasi & Kelengkapan Paket' : 'Package Specifications & Inclusions' }}</h2>
            <ul class="pkg-spec-list mb-4">
              <li><span class="text-muted">{{ $isId ? 'Kamera' : 'Cameras' }}</span> <strong>{{ $package->cameras ?: '-' }}</strong></li>
              <li><span class="text-muted">{{ $isId ? 'Perekam Unit (DVR/NVR)' : 'Recorder Unit (DVR/NVR)' }}</span> <strong>{{ $package->recorder_unit ?: '-' }}</strong></li>
              <li><span class="text-muted">{{ $isId ? 'Penyimpanan (HDD)' : 'Storage (HDD)' }}</span> <strong>{{ $package->storage ?: '-' }}</strong></li>
              <li><span class="text-muted">{{ $isId ? 'Power & Konektor' : 'Power & Connectors' }}</span> <strong>{{ $package->power_connectors ?: '-' }}</strong></li>
              <li><span class="text-muted">{{ $isId ? 'Kabel RG59+P' : 'RG59+P Cable' }}</span> <strong>{{ $package->cable ?: '-' }}</strong></li>
              <li><span class="text-muted">{{ $isId ? 'Layanan Instalasi' : 'Installation Service' }}</span> <strong>{{ $package->service ?: '-' }}</strong></li>
            </ul>

            @if($pkgDescriptionHtml)
              <div class="pt-3 border-top">
                <h2 class="h5 fw-bold mb-2">{{ $isId ? 'Detail & Keunggulan Paket' : 'Package Overview & Highlights' }}</h2>
                <div class="text-muted">{!! $pkgDescriptionHtml !!}</div>
              </div>
            @endif
          </div>
        </div>

        <div class="col-lg-4">
          <div class="detail-spec-card">
            <div class="pkg-web-price-note mb-1">
              {{ $isId ? 'Harga Spesial Order Website' : 'Special Website Order Price' }}
            </div>
            <div class="pkg-price-tag mb-3" style="color: var(--brand-red);">{{ $formattedPrice }}</div>
            <p class="small text-muted mb-4">
              {{ $isId
                ? 'Sudah termasuk konsultasi titik kamera, pemasangan rapi oleh teknisi lokal Bali, dan setting pantau online di HP.'
                : 'Includes camera angle consultation, neat installation by local Bali technicians, and smartphone remote viewing setup.' }}
            </p>
            <button
              type="button"
              class="btn-crimson-pill w-100 mb-3"
              data-bs-toggle="modal"
              data-bs-target="#waOrderModal"
              data-pkg-name="{{ $package->name }} ({{ $packageBrands[0] ?? 'Official' }}) - {{ $formattedPrice }} ({{ $isId ? 'Harga Spesial Website' : 'Special Website Order Price' }})"
            >
              {{ $isId ? 'Pesan Paket via WhatsApp' : 'Order Package via WhatsApp' }}
            </button>
            <div class="small text-muted border-top pt-3">
              <div>
                <strong>{{ $isId ? 'Area Layanan:' : 'Service Area:' }}</strong>
                @if(isset($serviceAreaList) && $serviceAreaList->count() > 0)
                  <div class="d-flex flex-wrap gap-1 mt-2">
                    @foreach($serviceAreaList as $areaItem)
                      @php
                        $areaUrl = $isId
                            ? route('areas.show', ['serviceArea' => $areaItem->slug])
                            : route('areas.show', ['serviceArea' => $areaItem->slug, 'lang' => 'en']);
                      @endphp
                      <a href="{{ $areaUrl }}" class="bali-area-chip text-decoration-none">CCTV {{ $areaItem->name }}</a>
                    @endforeach
                  </div>
                @else
                  Uluwatu, Denpasar, Badung, Canggu, Seminyak, Kuta, Ubud, Gianyar, Tabanan, Jimbaran, Nusa Dua, Sanur
                @endif
              </div>
              <div class="mt-2"><strong>WhatsApp:</strong> <a href="https://wa.me/{{ $rawDigitsPhone }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">{{ $displayPhone }}</a></div>
            </div>
          </div>
        </div>
      </div>

      @if($relatedPackages->count() > 0)
        <section class="mt-5" aria-labelledby="related-packages-heading">
          <h2 id="related-packages-heading" class="h4 fw-bolder mb-3">
            {{ $isId ? 'Paket CCTV Bali Lainnya' : 'Other CCTV Packages in Bali' }}
          </h2>
          <div class="row g-3">
            @foreach($relatedPackages as $relatedPkg)
              @php
                $relatedUrl = $isId
                    ? route('packages.show', ['package' => $relatedPkg->slug])
                    : route('packages.show', ['package' => $relatedPkg->slug, 'lang' => 'en']);
              @endphp
              <div class="col-md-4">
                <a href="{{ $relatedUrl }}" class="detail-spec-card d-block text-decoration-none text-dark h-100">
                  <span class="badge bg-brand-soft font-mono-tech mb-2">
                    {{ $relatedPkg->channel?->total_channels ? $relatedPkg->channel->total_channels . 'CH' : 'PKG' }}
                  </span>
                  <h3 class="h6 fw-bold mb-1">{{ $relatedPkg->name }}</h3>
                  <div class="fw-bolder text-brand-red mb-2">Rp {{ number_format((float) $relatedPkg->price, 0, ',', '.') }}</div>
                  <div class="small text-muted">{{ $isId ? 'Lihat detail paket →' : 'View package details →' }}</div>
                </a>
              </div>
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
              <input type="text" id="modalArea" class="form-control" placeholder="{{ $isId ? 'cth., Denpasar / Canggu / Seminyak' : 'e.g., Denpasar / Canggu / Seminyak' }}">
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
