<?php

namespace App\Http\Controllers;

use App\Models\AboutFeature;
use App\Models\AboutUs;
use App\Models\Brand;
use App\Models\Channel;
use App\Models\Package;
use App\Models\PastProject;
use App\Models\Promotion;
use App\Models\ServiceArea;
use App\Models\Setting;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class FrontController extends Controller
{
    /**
     * Display the public landing page (default language: Indonesian for local Bali SEO).
     */
    public function index(Request $request): View
    {
        Visitor::recordVisit($request);

        $currentLang = $this->resolveLanguage($request);

        $channelList = Channel::orderBy('total_channels')->get();
        $brandList = Brand::orderBy('name')->get();
        $packageList = Package::with(['channel'])->orderBy('sequence')->latest()->get();
        $promotionList = Promotion::with('media')->orderBy('sequence')->latest()->get();
        $pastProjectList = PastProject::with('media')->orderBy('sequence')->latest()->get();
        $serviceAreaList = ServiceArea::query()->active()->ordered()->get();
        $aboutUsRecord = AboutUs::with(['media', 'features'])->latest()->first();
        $commonSettings = $this->loadCommonSettings();

        return view('front.index', [
            'currentLang' => $currentLang,
            'channelList' => $channelList,
            'brandList' => $brandList,
            'packageList' => $packageList,
            'promotionList' => $promotionList,
            'pastProjectList' => $pastProjectList,
            'serviceAreaList' => $serviceAreaList,
            'aboutUsRecord' => $aboutUsRecord,
            ...$commonSettings,
        ]);
    }

    /**
     * Display a dedicated SEO-friendly detail page for a CCTV package.
     */
    public function showPackage(Request $request, Package $package): View
    {
        Visitor::recordVisit($request);

        $currentLang = $this->resolveLanguage($request);
        $package->load('channel');

        $relatedPackages = Package::with('channel')
            ->whereKeyNot($package->id)
            ->orderBy('sequence')
            ->latest()
            ->take(3)
            ->get();

        $serviceAreaList = ServiceArea::query()->active()->ordered()->get();

        return view('front.package-detail', [
            'currentLang' => $currentLang,
            'package' => $package,
            'relatedPackages' => $relatedPackages,
            'serviceAreaList' => $serviceAreaList,
            ...$this->loadCommonSettings(),
        ]);
    }

    /**
     * Display a dedicated SEO-friendly detail page for a completed installation project.
     */
    public function showProject(Request $request, PastProject $pastProject): View
    {
        Visitor::recordVisit($request);

        $currentLang = $this->resolveLanguage($request);
        $pastProject->load('media');

        $relatedProjects = PastProject::with('media')
            ->whereKeyNot($pastProject->id)
            ->orderBy('sequence')
            ->latest()
            ->take(3)
            ->get();

        $serviceAreaList = ServiceArea::query()->active()->ordered()->get();

        return view('front.project-detail', [
            'currentLang' => $currentLang,
            'project' => $pastProject,
            'relatedProjects' => $relatedProjects,
            'serviceAreaList' => $serviceAreaList,
            ...$this->loadCommonSettings(),
        ]);
    }

    /**
     * Display a dedicated local SEO landing page for a Bali service area.
     */
    public function showArea(Request $request, ServiceArea $serviceArea): View
    {
        abort_unless($serviceArea->is_active, 404);

        Visitor::recordVisit($request);

        $currentLang = $this->resolveLanguage($request);

        $packageList = Package::with('channel')
            ->orderBy('sequence')
            ->latest()
            ->take(6)
            ->get();

        $pastProjectList = PastProject::with('media')
            ->orderBy('sequence')
            ->latest()
            ->take(3)
            ->get();

        $otherAreas = ServiceArea::query()
            ->active()
            ->whereKeyNot($serviceArea->id)
            ->ordered()
            ->get();

        return view('front.area-detail', [
            'currentLang' => $currentLang,
            'serviceArea' => $serviceArea,
            'packageList' => $packageList,
            'pastProjectList' => $pastProjectList,
            'otherAreas' => $otherAreas,
            ...$this->loadCommonSettings(),
        ]);
    }

    /**
     * Generate dynamic robots.txt with an absolute sitemap URL for search engine crawlers.
     */
    public function robots(): Response
    {
        $sitemapUrl = url('/sitemap.xml');

        $content = <<<TXT
User-agent: *
Allow: /
Disallow: /admin
Disallow: /admin/
Disallow: /login
Disallow: /logout

Sitemap: {$sitemapUrl}
TXT;

        return response($content."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * Generate XML sitemap with reciprocal hreflang links for home, service areas, packages, and projects.
     */
    public function sitemap(): Response
    {
        $homeLastMod = $this->resolveLastModifiedDate()->toAtomString();
        $baseUrl = rtrim(url('/'), '/');
        $enHomeUrl = route('home', ['lang' => 'en']);

        $promoImages = [
            [
                'loc' => asset('images/hero-pasang-cctv-murah-bali-poster.webp'),
                'title' => 'RV CCTV Technology Bali - Pasang CCTV Murah & Bergaransi Resmi 2 Tahun',
            ],
            [
                'loc' => asset('images/promotions/promo-cctv-villa-bali-ip-camera.webp'),
                'title' => 'Promo Vila Bali Diskon 15% Paket IP Camera 8CH & 16CH - RV CCTV Bali',
            ],
            [
                'loc' => asset('images/promotions/promo-cctv-wireless-wifi-ezviz-bali.webp'),
                'title' => 'Promo Starter Kit CCTV Wireless Wi-Fi 2 Kamera Rp 1,75 Juta - RV CCTV Bali',
            ],
            [
                'loc' => asset('images/promotions/promo-cctv-colorvu-night-vision-bali.webp'),
                'title' => 'Best Seller Bali Paket 4 Kamera CCTV ColorVu Full Color 24 Jam - RV CCTV Bali',
            ],
            [
                'loc' => asset('images/promotions/promo-cctv-kantor-toko-gudang-bali.webp'),
                'title' => 'Paket Bisnis CCTV Toko, Kantor & Gudang 8CH-16CH Bali - RV CCTV Bali',
            ],
            [
                'loc' => asset('images/promotions/banner-promo-jasa-pasang-cctv-murah-bali.webp'),
                'title' => 'Promo Spesial Jasa Pasang CCTV Murah & Bergaransi di Bali - RV CCTV Technology',
            ],
        ];

        $heroVideoMeta = [
            'thumbnail_loc' => asset('images/hero-pasang-cctv-murah-bali-poster.webp'),
            'title' => 'Jasa Pasang & Paket CCTV Murah Bergaransi di Bali - RV CCTV Technology',
            'description' => 'Video profil layanan pasang CCTV vila, rumah, dan bisnis di Bali mulai Rp 2 jutaan dengan survei gratis, pemantauan HP 24/7, dan garansi resmi 2 tahun.',
            'content_loc' => asset('video/jasa-pasang-cctv-murah-bali-rv-cctv.mp4'),
            'duration' => 10,
        ];

        $urlBlocks = [];
        $urlBlocks[] = $this->buildMultilingualUrlXml($baseUrl, $enHomeUrl, $homeLastMod, 'weekly', '1.0', $promoImages, $heroVideoMeta);

        $serviceAreas = ServiceArea::query()->active()->select(['slug', 'updated_at'])->ordered()->get();
        foreach ($serviceAreas as $serviceArea) {
            $idUrl = route('areas.show', ['serviceArea' => $serviceArea->slug]);
            $enUrl = route('areas.show', ['serviceArea' => $serviceArea->slug, 'lang' => 'en']);
            $lastMod = ($serviceArea->updated_at ?? now())->toAtomString();
            $urlBlocks[] = $this->buildMultilingualUrlXml($idUrl, $enUrl, $lastMod, 'weekly', '0.9');
        }

        $packages = Package::query()->select(['slug', 'updated_at'])->orderBy('sequence')->latest()->get();
        foreach ($packages as $package) {
            $idUrl = route('packages.show', ['package' => $package->slug]);
            $enUrl = route('packages.show', ['package' => $package->slug, 'lang' => 'en']);
            $lastMod = ($package->updated_at ?? now())->toAtomString();
            $urlBlocks[] = $this->buildMultilingualUrlXml($idUrl, $enUrl, $lastMod, 'weekly', '0.8');
        }

        $projects = PastProject::query()->select(['slug', 'updated_at'])->orderBy('sequence')->latest()->get();
        foreach ($projects as $project) {
            $idUrl = route('projects.show', ['pastProject' => $project->slug]);
            $enUrl = route('projects.show', ['pastProject' => $project->slug, 'lang' => 'en']);
            $lastMod = ($project->updated_at ?? now())->toAtomString();
            $urlBlocks[] = $this->buildMultilingualUrlXml($idUrl, $enUrl, $lastMod, 'monthly', '0.7');
        }

        $joinedBlocks = implode("\n", $urlBlocks);

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
        xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">
{$joinedBlocks}
</urlset>
XML;

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * Build reciprocal Indonesian (default) and English <url> entries for XML sitemap.
     *
     * @param  list<array{loc: string, title: string}>  $images
     * @param  ?array{thumbnail_loc: string, title: string, description: string, content_loc: string, duration: int}  $video
     */
    private function buildMultilingualUrlXml(
        string $idUrl,
        string $enUrl,
        string $lastMod,
        string $changeFreq,
        string $priority,
        array $images = [],
        ?array $video = null
    ): string {
        $escapedIdUrl = htmlspecialchars($idUrl, ENT_XML1, 'UTF-8');
        $escapedEnUrl = htmlspecialchars($enUrl, ENT_XML1, 'UTF-8');

        $hreflangLinks = <<<XML
        <xhtml:link rel="alternate" hreflang="id" href="{$escapedIdUrl}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{$escapedEnUrl}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{$escapedIdUrl}"/>
XML;

        $imageXmlLines = [];
        foreach ($images as $imageItem) {
            $escapedLoc = htmlspecialchars($imageItem['loc'], ENT_XML1, 'UTF-8');
            $escapedTitle = htmlspecialchars($imageItem['title'], ENT_XML1, 'UTF-8');
            $imageXmlLines[] = <<<XML
        <image:image>
            <image:loc>{$escapedLoc}</image:loc>
            <image:title>{$escapedTitle}</image:title>
        </image:image>
XML;
        }
        $imageBlock = $imageXmlLines !== [] ? "\n".implode("\n", $imageXmlLines) : '';

        $videoBlock = '';
        if ($video !== null) {
            $escapedThumb = htmlspecialchars($video['thumbnail_loc'], ENT_XML1, 'UTF-8');
            $escapedVideoTitle = htmlspecialchars($video['title'], ENT_XML1, 'UTF-8');
            $escapedVideoDesc = htmlspecialchars($video['description'], ENT_XML1, 'UTF-8');
            $escapedContentLoc = htmlspecialchars($video['content_loc'], ENT_XML1, 'UTF-8');
            $durationSeconds = (int) $video['duration'];
            $videoBlock = "\n".<<<XML
        <video:video>
            <video:thumbnail_loc>{$escapedThumb}</video:thumbnail_loc>
            <video:title>{$escapedVideoTitle}</video:title>
            <video:description>{$escapedVideoDesc}</video:description>
            <video:content_loc>{$escapedContentLoc}</video:content_loc>
            <video:duration>{$durationSeconds}</video:duration>
        </video:video>
XML;
        }

        return <<<XML
    <url>
        <loc>{$escapedIdUrl}</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>{$changeFreq}</changefreq>
        <priority>{$priority}</priority>
{$hreflangLinks}{$imageBlock}{$videoBlock}
    </url>
    <url>
        <loc>{$escapedEnUrl}</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>{$changeFreq}</changefreq>
        <priority>{$priority}</priority>
{$hreflangLinks}{$imageBlock}{$videoBlock}
    </url>
XML;
    }

    /**
     * Resolve the active visitor language deterministically from the URL query,
     * defaulting to Indonesian ('id') so canonical URLs stay consistent for crawlers.
     */
    private function resolveLanguage(Request $request): string
    {
        $requestedLang = strtolower((string) $request->query('lang', ''));

        return $requestedLang === 'en' ? 'en' : 'id';
    }

    /**
     * Load shared site contact and social settings for public views.
     *
     * @return array{addressSetting: ?Setting, phoneSetting: ?Setting, socialSetting: ?Setting}
     */
    private function loadCommonSettings(): array
    {
        $settings = Setting::query()
            ->whereIn('name', ['address', 'phone_number', 'social_media'])
            ->get()
            ->keyBy('name');

        return [
            'addressSetting' => $settings->get('address'),
            'phoneSetting' => $settings->get('phone_number'),
            'socialSetting' => $settings->get('social_media'),
        ];
    }

    /**
     * Resolve the latest content update timestamp across public landing page data.
     */
    private function resolveLastModifiedDate(): Carbon
    {
        $timestamps = collect([
            Package::query()->max('updated_at'),
            Promotion::query()->max('updated_at'),
            PastProject::query()->max('updated_at'),
            ServiceArea::query()->max('updated_at'),
            AboutUs::query()->max('updated_at'),
            AboutFeature::query()->max('updated_at'),
            Setting::query()->max('updated_at'),
        ])
            ->filter()
            ->map(fn (mixed $timestamp): Carbon => Carbon::parse($timestamp));

        return $timestamps->max() ?? now();
    }
}
