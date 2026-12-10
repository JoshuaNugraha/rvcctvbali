<?php

namespace App\Http\Controllers;

use App\Models\AboutFeature;
use App\Models\AboutUs;
use App\Models\Brand;
use App\Models\Channel;
use App\Models\Package;
use App\Models\PastProject;
use App\Models\Promotion;
use App\Models\Setting;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class FrontController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        Visitor::recordVisit($request);

        $requestedLang = strtolower((string) $request->query('lang', ''));
        if (in_array($requestedLang, ['en', 'id'], true)) {
            $request->session()->put('visitorLang', $requestedLang);
        }

        $currentLang = $request->session()->get('visitorLang', 'en');

        $channelList = Channel::orderBy('total_channels')->get();
        $brandList = Brand::orderBy('name')->get();
        $packageList = Package::with(['channel'])->orderBy('sequence')->latest()->get();
        $promotionList = Promotion::with('media')->orderBy('sequence')->latest()->get();
        $pastProjectList = PastProject::with('media')->orderBy('sequence')->latest()->get();
        $aboutUsRecord = AboutUs::with(['media', 'features'])->latest()->first();
        $addressSetting = Setting::where('name', 'address')->first();
        $phoneSetting = Setting::where('name', 'phone_number')->first();
        $socialSetting = Setting::where('name', 'social_media')->first();

        return view('front.index', compact(
            'currentLang',
            'channelList',
            'brandList',
            'packageList',
            'promotionList',
            'pastProjectList',
            'aboutUsRecord',
            'addressSetting',
            'phoneSetting',
            'socialSetting'
        ));
    }

    /**
     * Generate dynamic robots.txt with an absolute sitemap URL for search engine crawlers.
     */
    public function robots(): Response
    {
        $sitemapUrl = route('sitemap');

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
     * Generate XML sitemap with reciprocal hreflang links for search engines.
     */
    public function sitemap(): Response
    {
        $lastMod = $this->resolveLastModifiedDate()->toAtomString();
        $baseUrl = rtrim(url('/'), '/');
        $idUrl = route('home', ['lang' => 'id']);

        $escapedBaseUrl = htmlspecialchars($baseUrl, ENT_XML1, 'UTF-8');
        $escapedIdUrl = htmlspecialchars($idUrl, ENT_XML1, 'UTF-8');

        $hreflangLinks = <<<XML
        <xhtml:link rel="alternate" hreflang="en" href="{$escapedBaseUrl}"/>
        <xhtml:link rel="alternate" hreflang="id" href="{$escapedIdUrl}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{$escapedBaseUrl}"/>
XML;

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
    <url>
        <loc>{$escapedBaseUrl}</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
{$hreflangLinks}
    </url>
    <url>
        <loc>{$escapedIdUrl}</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
{$hreflangLinks}
    </url>
</urlset>
XML;

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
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
            AboutUs::query()->max('updated_at'),
            AboutFeature::query()->max('updated_at'),
            Setting::query()->max('updated_at'),
        ])
            ->filter()
            ->map(fn (mixed $timestamp): Carbon => Carbon::parse($timestamp));

        return $timestamps->max() ?? now();
    }
}
