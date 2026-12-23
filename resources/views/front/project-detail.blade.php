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
  $idUrl = route('projects.show', ['pastProject' => $project->slug]);
  $enUrl = route('projects.show', ['pastProject' => $project->slug, 'lang' => 'en']);
  $canonicalUrl = $isId ? $idUrl : $enUrl;
  $homeUrl = $isId ? $baseUrl : route('home', ['lang' => 'en']);
  $rawProjectMediaUrl = $project->getFirstMediaUrl('project_image');
  $projectMediaUrl = $rawProjectMediaUrl ? url($rawProjectMediaUrl) : asset('logo.png');
  $locationLabel = $project->sub_title ?: 'Bali, Indonesia';

  $projectDescHtml = $isId
      ? ($project->description_ina ?: $project->description_eng)
      : ($project->description_eng ?: $project->description_ina);
  $projectDescPlain = trim(strip_tags((string) $projectDescHtml));

  $seoTitle = $isId
      ? "{$project->title} ({$locationLabel}) - Proyek Pasang CCTV Bali | RV CCTV Technology"
      : "{$project->title} ({$locationLabel}) - Bali CCTV Installation Project | RV CCTV Technology";
  $seoDescription = $projectDescPlain !== ''
      ? \Illuminate\Support\Str::limit($projectDescPlain, 155)
      : ($isId
          ? "Dokumentasi proyek instalasi CCTV {$project->title} di {$locationLabel} oleh tim teknisi profesional RV CCTV Technology Bali."
          : "CCTV installation project portfolio: {$project->title} in {$locationLabel} by RV CCTV Technology Bali.");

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
                      'name' => $isId ? 'Proyek Instalasi CCTV Bali' : 'Bali CCTV Projects',
                      'item' => $homeUrl . '#past-projects',
                  ],
                  [
                      '@type' => 'ListItem',
                      'position' => 3,
                      'name' => $project->title,
                      'item' => $canonicalUrl,
                  ],
              ],
          ],
          [
              '@type' => 'CreativeWork',
              'name' => $project->title,
              'headline' => "{$project->title} - {$locationLabel}",
              'description' => $seoDescription,
              'url' => $canonicalUrl,
              'image' => $projectMediaUrl,
              'contentLocation' => [
                  '@type' => 'Place',
                  'name' => $locationLabel,
              ],
              'creator' => [
                  '@type' => 'LocalBusiness',
                  '@id' => $baseUrl . '/#organization',
                  'name' => 'RV CCTV TECHNOLOGY BALI',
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
  <meta name="keywords" content="rvcctvbali, rvcctv, rv cctv bali, cctv solution bali, hikvision bali, dahua bali, hilook bali, ezviz bali, {{ strtolower($project->title) }}, pasang cctv {{ strtolower($locationLabel) }}">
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

  <meta property="og:type" content="article">
  <meta property="og:site_name" content="RV CCTV TECHNOLOGY BALI">
  <meta property="og:title" content="{{ $seoTitle }}">
  <meta property="og:description" content="{{ $seoDescription }}">
  <meta property="og:url" content="{{ $canonicalUrl }}">
  <meta property="og:image" content="{{ $projectMediaUrl }}">
  <meta property="og:locale" content="{{ $isId ? 'id_ID' : 'en_US' }}">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $seoTitle }}">
  <meta name="twitter:description" content="{{ $seoDescription }}">
  <meta name="twitter:image" content="{{ $projectMediaUrl }}">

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
          <a href="{{ $homeUrl }}#past-projects" class="nav-pill-link text-decoration-none">
            {{ $isId ? '← Semua Proyek' : '← All Projects' }}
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
            data-pkg-name="{{ $isId ? 'Konsultasi Proyek Mirip: ' . $project->title : 'Project Consultation Similar To: ' . $project->title }}"
          >
            {{ $isId ? 'Konsultasi Gratis' : 'Free Consultation' }}
          </button>
        </div>
      </nav>
    </div>
  </header>

  <nav class="detail-breadcrumb-bar" aria-label="Breadcrumb">
    <div class="container">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ $homeUrl }}" class="text-decoration-none text-muted">{{ $isId ? 'Beranda' : 'Home' }}</a></li>
        <li class="breadcrumb-item"><a href="{{ $homeUrl }}#past-projects" class="text-decoration-none text-muted">{{ $isId ? 'Proyek CCTV Bali' : 'Bali CCTV Projects' }}</a></li>
        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">{{ $project->title }}</li>
      </ol>
    </div>
  </nav>

  <main class="py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-8">
          <article class="detail-spec-card">
            <span class="badge bg-brand-soft font-mono-tech mb-2">{{ strtoupper($locationLabel) }}</span>
            <h1 class="h2 fw-bolder mb-3">{{ $project->title }}</h1>

            @if($project->getFirstMediaUrl('project_image'))
              <img src="{{ $project->getFirstMediaUrl('project_image') }}" alt="{{ $project->title }} - Instalasi CCTV {{ $locationLabel }}" class="detail-project-cover mb-4">
            @endif

            <div class="text-muted lh-lg">
              @if($projectDescHtml)
                {!! $projectDescHtml !!}
              @else
                <p>
                  {{ $isId
                    ? "Instalasi sistem kamera CCTV profesional di area {$locationLabel} oleh tim teknisi RV CCTV Technology Bali dengan jalur kabel rapi dan garansi resmi."
                    : "Professional CCTV surveillance installation in {$locationLabel} by RV CCTV Technology Bali with neat concealed cabling and official warranty." }}
                </p>
              @endif
            </div>
          </article>
        </div>

        <div class="col-lg-4">
          <div class="detail-spec-card">
            <span class="badge bg-brand-soft font-mono-tech mb-2">{{ $isId ? 'INGIN INSTALASI SERUPA?' : 'NEED A SIMILAR SETUP?' }}</span>
            <h2 class="h5 fw-bold mb-2">{{ $isId ? 'Gratis Survei & Estimasi Lokasi Bali' : 'Free Bali Site Survey & Quote' }}</h2>
            <p class="small text-muted mb-4">
              {{ $isId
                ? 'Diskusikan kebutuhan titik kamera untuk rumah, vila, hotel, toko, atau kantor Anda bersama teknisi kami.'
                : 'Discuss your camera coverage needs for your home, villa, hotel, shop, or office with our local technicians.' }}
            </p>
            <button
              type="button"
              class="btn-crimson-pill w-100 mb-3"
              data-bs-toggle="modal"
              data-bs-target="#waOrderModal"
              data-pkg-name="{{ $isId ? 'Konsultasi Proyek Serupa: ' . $project->title : 'Similar Project Inquiry: ' . $project->title }}"
            >
              {{ $isId ? 'Konsultasi via WhatsApp' : 'Consult via WhatsApp' }}
            </button>
            <a href="{{ $homeUrl }}#list-paket" class="btn btn-outline-dark w-100 rounded-pill fw-semibold">
              {{ $isId ? 'Lihat Daftar Harga Paket CCTV' : 'View CCTV Package Pricelist' }}
            </a>
            @if(isset($serviceAreaList) && $serviceAreaList->count() > 0)
              <div class="small text-muted border-top pt-3 mt-3">
                <strong>{{ $isId ? 'Area Layanan Bali:' : 'Bali Service Areas:' }}</strong>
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
              </div>
            @endif
          </div>
        </div>
      </div>

      @if($relatedProjects->count() > 0)
        <section class="mt-5" aria-labelledby="related-projects-heading">
          <h2 id="related-projects-heading" class="h4 fw-bolder mb-3">
            {{ $isId ? 'Proyek Instalasi CCTV Bali Lainnya' : 'Other Bali CCTV Installation Projects' }}
          </h2>
          <div class="row g-3">
            @foreach($relatedProjects as $relatedProj)
              @php
                $relatedProjUrl = $isId
                    ? route('projects.show', ['pastProject' => $relatedProj->slug])
                    : route('projects.show', ['pastProject' => $relatedProj->slug, 'lang' => 'en']);
              @endphp
              <div class="col-md-4">
                <a href="{{ $relatedProjUrl }}" class="detail-spec-card d-block text-decoration-none text-dark h-100">
                  <span class="badge bg-brand-soft font-mono-tech mb-2">{{ strtoupper($relatedProj->sub_title ?: 'BALI') }}</span>
                  <h3 class="h6 fw-bold mb-2">{{ $relatedProj->title }}</h3>
                  <div class="small text-muted">{{ $isId ? 'Lihat detail proyek →' : 'View project details →' }}</div>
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
              {{ $isId ? 'Konsultasi & Survei Lokasi' : 'Consultation & Site Survey' }}
            </h4>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body px-4 pb-4">
          <form id="waQuickForm">
            <x-honeypot />
            <div class="mb-3">
              <label class="form-label small fw-bold text-muted">{{ $isId ? 'Layanan yang Dipilih' : 'Selected Service' }}</label>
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
