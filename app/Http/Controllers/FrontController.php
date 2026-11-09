<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\Brand;
use App\Models\Channel;
use App\Models\Package;
use App\Models\PastProject;
use App\Models\Promotion;
use App\Models\Setting;
use App\Models\Visitor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        return $this->index($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('front.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id): View
    {
        return $this->index($request);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id): View
    {
        return $this->index($request);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        return redirect()->route('front.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        return redirect()->route('front.index');
    }

    /**
     * Generate XML sitemap for search engines.
     */
    public function sitemap(): Response
    {
        $lastMod = now()->toAtomString();
        $baseUrl = rtrim(url('/'), '/');
        $idUrl = route('home', ['lang' => 'id']);
        $enUrl = route('home', ['lang' => 'en']);

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
    <url>
        <loc>{$baseUrl}</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
        <xhtml:link rel="alternate" hreflang="id" href="{$idUrl}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{$enUrl}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{$baseUrl}"/>
    </url>
    <url>
        <loc>{$idUrl}</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{$enUrl}</loc>
        <lastmod>{$lastMod}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
</urlset>
XML;

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
