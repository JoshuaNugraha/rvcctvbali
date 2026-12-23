<?php

namespace Database\Seeders;

use App\Models\AboutFeature;
use App\Models\AboutUs;
use App\Models\Brand;
use App\Models\Channel;
use App\Models\Package;
use App\Models\PastProject;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::first();
        $adminId = $adminUser?->id;

        // Channels
        $channelsData = [
            ['total_channels' => 4, 'user_id' => $adminId],
            ['total_channels' => 8, 'user_id' => $adminId],
            ['total_channels' => 16, 'user_id' => $adminId],
            ['total_channels' => 32, 'user_id' => $adminId],
        ];

        foreach ($channelsData as $channel) {
            Channel::firstOrCreate(
                ['total_channels' => $channel['total_channels']],
                $channel
            );
        }

        // Brands
        $brandsData = [
            ['name' => 'Hikvision', 'picture' => 'brands/hikvision.png', 'user_id' => $adminId],
            ['name' => 'Dahua', 'picture' => 'brands/dahua.png', 'user_id' => $adminId],
            ['name' => 'HiLook', 'picture' => 'brands/hilook.png', 'user_id' => $adminId],
            ['name' => 'EZVIZ', 'picture' => 'brands/ezviz.png', 'user_id' => $adminId],
            ['name' => 'Imou', 'picture' => 'brands/imou.png', 'user_id' => $adminId],
        ];

        foreach ($brandsData as $brand) {
            Brand::firstOrCreate(
                ['name' => $brand['name']],
                $brand
            );
        }

        $channelFour = Channel::where('total_channels', 4)->first();
        $channelEight = Channel::where('total_channels', 8)->first();
        $channelSixteen = Channel::where('total_channels', 16)->first();

        // Packages
        $packagesData = [
            [
                'sequence' => 1,
                'name' => 'Hikvision 4-Camera Home Security Package',
                'slug' => 'hikvision-4-camera-home-security-package',
                'channel_id' => $channelFour?->id,
                'brands' => ['Hikvision'],
                'price' => 3850000,
                'cameras' => '4 Units (Outdoor / Indoor)',
                'recorder_unit' => '4-Channel DVR',
                'storage' => '500GB Surveillance Hard Drive',
                'power_connectors' => 'Adapter/PSU + BNC + DC Jacks',
                'cable' => 'Free 40 Meters (10M / Camera)',
                'service' => 'Free Installation & Online Setup',
                'description_eng' => 'Includes 4x 2MP Full HD Indoor/Outdoor Cameras, 4-Channel DVR, 1TB Surveillance HDD, and free standard installation across Bali.',
                'description_ina' => 'Termasuk 4x Kamera Indoor/Outdoor 2MP Full HD, DVR 4-Channel, HDD Surveillance 1TB, dan gratis instalasi standar di seluruh Bali.',
                'user_id' => $adminId,
            ],
            [
                'sequence' => 2,
                'name' => 'Dahua 8-Camera Villa ColorVu Package',
                'slug' => 'dahua-8-camera-villa-colorvu-package',
                'channel_id' => $channelEight?->id,
                'brands' => ['Dahua'],
                'price' => 7450000,
                'cameras' => '8 Units (Outdoor / Indoor)',
                'recorder_unit' => '8-Channel DVR',
                'storage' => '1TB Surveillance Hard Drive',
                'power_connectors' => 'Adapter/PSU + BNC + DC Jacks',
                'cable' => 'Free 80 Meters (10M / Camera)',
                'service' => 'Free Installation & Online Setup',
                'description_eng' => 'Includes 8x 5MP Full Color Night Vision Cameras, 8-Channel NVR, 2TB Western Digital Purple HDD, PoE Switch, and mobile remote monitoring setup.',
                'description_ina' => 'Termasuk 8x Kamera 5MP Full Color Night Vision, NVR 8-Channel, HDD Western Digital Purple 2TB, PoE Switch, dan setup pemantauan jarak jauh di HP.',
                'user_id' => $adminId,
            ],
            [
                'sequence' => 3,
                'name' => 'HiLook 4-Camera Economical Package',
                'slug' => 'hilook-4-camera-economical-package',
                'channel_id' => $channelFour?->id,
                'brands' => ['HiLook'],
                'price' => 2950000,
                'cameras' => '4 Units (Outdoor / Indoor)',
                'recorder_unit' => '4-Channel DVR',
                'storage' => '500GB Surveillance Hard Drive',
                'power_connectors' => 'Adapter/PSU + BNC + DC Jacks',
                'cable' => 'Free 40 Meters (10M / Camera)',
                'service' => 'Free Installation & Online Setup',
                'description_eng' => 'Cost-effective 1080P HD security setup designed for small shops and residential houses in Denpasar & Badung.',
                'description_ina' => 'Paket keamanan 1080P HD hemat biaya untuk toko kecil dan rumah tinggal di Denpasar & Badung.',
                'user_id' => $adminId,
            ],
            [
                'sequence' => 4,
                'name' => 'Dahua 16-Camera Analog CCTV Package',
                'slug' => 'dahua-16-camera-analog-cctv-package',
                'channel_id' => $channelSixteen?->id,
                'brands' => ['Dahua'],
                'price' => 12600000,
                'cameras' => '16 Units (Outdoor / Indoor)',
                'recorder_unit' => '16-Channel DVR',
                'storage' => '2TB Surveillance Hard Drive',
                'power_connectors' => 'Adapter/PSU + BNC + DC Jacks',
                'cable' => 'Free 160 Meters (10M / Camera)',
                'service' => 'Free Installation & Online Setup',
                'description_eng' => 'Complete Dahua 16-channel analog CCTV package for villas, hotels, shops, offices, and warehouses across Bali including free installation and mobile remote viewing setup.',
                'description_ina' => 'Paket lengkap CCTV Analog Dahua 16 channel siap pasang untuk vila, hotel, toko, kantor, dan gudang di seluruh Bali termasuk gratis instalasi dan setting pantau HP.',
                'user_id' => $adminId,
            ],
            [
                'sequence' => 5,
                'name' => 'Hikvision 16-Camera Analog CCTV Package',
                'slug' => 'hikvision-16-camera-analog-cctv-package',
                'channel_id' => $channelSixteen?->id,
                'brands' => ['Hikvision'],
                'price' => 17950000,
                'cameras' => '16 Units (Outdoor / Indoor)',
                'recorder_unit' => '16-Channel DVR',
                'storage' => '2TB Surveillance Hard Drive',
                'power_connectors' => 'Adapter/PSU + BNC + DC Jacks',
                'cable' => 'Free 160 Meters (10M / Camera)',
                'service' => 'Free Installation & Online Setup',
                'description_eng' => 'Official-warranty Hikvision 16-channel analog CCTV security package for large properties, resorts, offices, and warehouses in Bali with full installation and smartphone monitoring.',
                'description_ina' => 'Paket CCTV Analog Hikvision 16 channel bergaransi resmi untuk properti besar, resor, kantor, dan gudang di Bali lengkap dengan instalasi rapi dan pantau via smartphone.',
                'user_id' => $adminId,
            ],
            [
                'sequence' => 6,
                'name' => 'HiLook 16-Camera Analog CCTV Package',
                'slug' => 'hilook-16-camera-analog-cctv-package',
                'channel_id' => $channelSixteen?->id,
                'brands' => ['HiLook'],
                'price' => 12500000,
                'cameras' => '16 Units (Outdoor / Indoor)',
                'recorder_unit' => '16-Channel DVR',
                'storage' => '2TB Surveillance Hard Drive',
                'power_connectors' => 'Adapter/PSU + BNC + DC Jacks',
                'cable' => 'Free 160 Meters (10M / Camera)',
                'service' => 'Free Installation & Online Setup',
                'description_eng' => 'Economical HiLook 16-channel analog CCTV package for commercial buildings, shops, offices, and warehouses in Bali including 160m cable, installation, and online mobile setup.',
                'description_ina' => 'Paket hemat CCTV Analog HiLook 16 channel untuk ruko, toko, kantor, dan gudang di Bali termasuk gratis kabel 160 meter, pemasangan rapi, dan setting online HP.',
                'user_id' => $adminId,
            ],
        ];

        foreach ($packagesData as $pkg) {
            Package::updateOrCreate(
                ['slug' => $pkg['slug']],
                $pkg
            );
        }

        // Promotions
        $promotionsData = [
            [
                'sequence' => 1,
                'name' => 'Promo Vila Bali Diskon 15% Paket IP Camera 8CH & 16CH',
                'slug' => 'bali-villa-security-year-end-special-discount',
                'description_eng' => 'Get 15% discount on 8-channel and 16-channel IP Camera security packages for Bali villas starting from Rp 6.5M, including free site survey in Badung & Gianyar and 2-year official warranty.',
                'description_ina' => 'Diskon 15% paket IP Camera 8CH & 16CH untuk vila di Bali mulai Rp 6,5 juta, termasuk gratis survei area Badung & Gianyar dan garansi resmi 2 tahun.',
                'price' => 6500000,
                'image' => 'images/promotions/promo-cctv-villa-bali-ip-camera.webp',
                'user_id' => $adminId,
            ],
            [
                'sequence' => 2,
                'name' => 'Promo Starter Kit CCTV Wireless Wi-Fi 2 Kamera',
                'slug' => 'smart-wireless-cctv-starter-kit-promo',
                'description_eng' => 'Smart wireless Wi-Fi CCTV starter kit with 2 cameras, two-way audio, human detection alerts, and mobile remote monitoring for only Rp 1.75M.',
                'description_ina' => 'Starter kit CCTV wireless Wi-Fi 2 kamera dengan audio 2 arah, deteksi manusia, dan pantau langsung via HP hanya Rp 1,75 juta.',
                'price' => 1750000,
                'image' => 'images/promotions/promo-cctv-wireless-wifi-ezviz-bali.webp',
                'user_id' => $adminId,
            ],
            [
                'sequence' => 3,
                'name' => 'Best Seller Bali Paket 4 Kamera CCTV ColorVu Full Color 24 Jam',
                'slug' => 'promo-paket-cctv-colorvu-full-color-malam-bali',
                'description_eng' => 'Best-selling 4-camera ColorVu full-color 24-hour night vision CCTV package in Bali at Rp 3.85M including DVR, surveillance HDD, and neat installation.',
                'description_ina' => 'Best seller Bali paket 4 kamera CCTV ColorVu full color 24 jam malam hari Rp 3,85 juta sudah termasuk DVR, HDD surveillance, dan pasang rapi.',
                'price' => 3850000,
                'image' => 'images/promotions/promo-cctv-colorvu-night-vision-bali.webp',
                'user_id' => $adminId,
            ],
            [
                'sequence' => 4,
                'name' => 'Paket Bisnis & Usaha CCTV Toko, Kantor & Gudang 8CH–16CH',
                'slug' => 'promo-paket-cctv-toko-kantor-gudang-bali',
                'description_eng' => 'Commercial 8CH and 16CH Pro CCTV surveillance package for shops, offices, and warehouses in Bali starting from Rp 7.45M with neat conduit installation.',
                'description_ina' => 'Paket bisnis & usaha CCTV toko, kantor, dan gudang 8CH & 16CH Pro mulai Rp 7,45 juta dengan instalasi pipa konduit rapi di seluruh Bali.',
                'price' => 7450000,
                'image' => 'images/promotions/promo-cctv-kantor-toko-gudang-bali.webp',
                'user_id' => $adminId,
            ],
        ];

        foreach ($promotionsData as $promo) {
            $imageRelPath = $promo['image'];
            unset($promo['image']);

            $promotionRecord = Promotion::updateOrCreate(
                ['slug' => $promo['slug']],
                $promo
            );

            $imageFullPath = public_path($imageRelPath);
            if (! app()->runningUnitTests() && ! $promotionRecord->hasMedia('promotion_image') && is_file($imageFullPath)) {
                $promotionRecord->addMedia($imageFullPath)
                    ->preservingOriginal()
                    ->usingFileName(basename($imageFullPath))
                    ->toMediaCollection('promotion_image');
            }
        }

        // Past Projects
        $projectsData = [
            [
                'sequence' => 1,
                'title' => 'The Palms Luxury Villa Complex',
                'sub_title' => 'Canggu, Bali',
                'slug' => 'the-palms-luxury-villa-complex',
                'description_eng' => 'Deployed 24-channel high-definition IP camera network covering perimeter fences, lobby, and pool areas with remote access on iOS & Android.',
                'description_ina' => 'Pemasangan jaringan IP Camera 24-channel definisi tinggi yang mencakup pagar keliling, lobi, dan area kolam renang dengan akses jarak jauh di iOS & Android.',
                'user_id' => $adminId,
            ],
            [
                'sequence' => 2,
                'title' => 'Boutique Eco Resort & Spa',
                'sub_title' => 'Ubud, Gianyar',
                'slug' => 'boutique-eco-resort-and-spa',
                'description_eng' => 'Installed discreet Dahua ColorVu night-vision cameras with fiber optic backbones preserving the natural aesthetic.',
                'description_ina' => 'Instalasi kamera malam Dahua ColorVu dengan jalur kabel fiber optik yang rapi untuk menjaga estetika alami resor.',
                'user_id' => $adminId,
            ],
            [
                'sequence' => 3,
                'title' => 'Denpasar Central Warehouse Logistics',
                'sub_title' => 'Denpasar Selatan',
                'slug' => 'denpasar-central-warehouse-logistics',
                'description_eng' => 'Implemented 32-camera optical zoom and license plate recognition (ANPR) system for cargo inbound/outbound management.',
                'description_ina' => 'Implementasi sistem 32 kamera optical zoom dan pengenalan plat nomor (ANPR) untuk manajemen keluar-masuk kargo.',
                'user_id' => $adminId,
            ],
        ];

        foreach ($projectsData as $project) {
            PastProject::updateOrCreate(
                ['slug' => $project['slug']],
                $project
            );
        }

        // About Us
        $aboutUs = AboutUs::updateOrCreate(
            ['title' => 'RV CCTV Bali Security Solutions'],
            [
                'sub_title_eng' => 'Serving on-site consultations and surveys across Denpasar, Badung, Gianyar, Tabanan, and surrounding areas in Bali.',
                'sub_title_ina' => 'Melayani survei dan konsultasi di tempat se-Bali (Denpasar, Badung, Gianyar, Tabanan).',
                'headline_eng' => 'Complete Security Solutions in Bali from Consultation to After-Sales Support.',
                'headline_ina' => 'Solusi Keamanan CCTV Terlengkap di Bali dari Konsultasi hingga Garansi Purnajual.',
                'description_eng' => 'RV CCTV Bali is dedicated to delivering state-of-the-art surveillance systems for villas, residences, hospitality resorts, and commercial enterprises across the Island of the Gods. We supply official warranty equipment from Hikvision, Dahua, and EZVIZ with 24/7 dedicated local technician support.',
                'description_ina' => 'RV CCTV Bali berkomitmen menghadirkan sistem keamanan CCTV terbaik untuk vila, rumah tinggal, resor perhotelan, dan tempat usaha di seluruh Bali. Kami menyediakan perangkat bergaransi resmi Hikvision, Dahua, dan EZVIZ dengan dukungan teknisi lokal berpengalaman.',
                'user_id' => $adminId,
            ]
        );

        // 4 About Features
        $aboutFeaturesData = [
            [
                'sequence' => 1,
                'title_eng' => '2-Year Official Warranty',
                'title_ina' => 'Garansi Resmi 2 Tahun',
                'description_eng' => '100% original units from authorized Hikvision, Dahua, and Ezviz distributors with hassle-free warranty claims in Bali.',
                'description_ina' => '100% unit original dari distributor resmi Hikvision, Dahua, dan Ezviz dengan klaim garansi mudah di Bali.',
            ],
            [
                'sequence' => 2,
                'title_eng' => 'Villa & Hotel Standard Installation',
                'title_ina' => 'Standar Instalasi Vila & Hotel',
                'description_eng' => "Concealed cable routing with neat protective conduits to preserve your building's architectural aesthetics.",
                'description_ina' => 'Jalur kabel tertutup dengan pipa pelindung rapi untuk menjaga estetika arsitektur bangunan Anda.',
            ],
            [
                'sequence' => 3,
                'title_eng' => 'Free Bali Area Survey',
                'title_ina' => 'Gratis Survei Area Bali',
                'description_eng' => 'Optimal lens placement recommendations to ensure every critical angle is covered with zero blind spots.',
                'description_ina' => 'Rekomendasi penempatan sudut kamera terbaik tanpa titik buta (zero blind spot).',
            ],
            [
                'sequence' => 4,
                'title_eng' => 'App Setup & Maintenance Support',
                'title_ina' => 'Panduan Aplikasi & Dukungan Teknisi',
                'description_eng' => 'Guided mobile app configuration until fully active, backed by responsive on-site technician support.',
                'description_ina' => 'Konfigurasi aplikasi HP hingga aktif dan siap pakai, didukung teknisi lokal yang responsif.',
            ],
        ];

        foreach ($aboutFeaturesData as $featureItem) {
            AboutFeature::updateOrCreate(
                [
                    'about_us_id' => $aboutUs->id,
                    'sequence' => $featureItem['sequence'],
                ],
                $featureItem
            );
        }

        $this->call(ServiceAreaSeeder::class);
    }
}
