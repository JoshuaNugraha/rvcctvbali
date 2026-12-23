<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ServiceArea extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'sequence',
        'name',
        'slug',
        'region_label',
        'sub_areas',
        'headline_ina',
        'headline_eng',
        'meta_title_ina',
        'meta_title_eng',
        'meta_description_ina',
        'meta_description_eng',
        'property_types_ina',
        'property_types_eng',
        'technical_focus_ina',
        'technical_focus_eng',
        'response_time_ina',
        'response_time_eng',
        'description_ina',
        'description_eng',
        'faqs_ina',
        'faqs_eng',
        'is_active',
        'user_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sequence' => 'integer',
            'sub_areas' => 'array',
            'faqs_ina' => 'array',
            'faqs_eng' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Normalize an area slug by stripping any redundant "cctv-" prefix.
     */
    public static function normalizeSlug(?string $rawSlug, string $fallbackName): string
    {
        $baseSlug = Str::slug($rawSlug ?: $fallbackName);
        $stripped = preg_replace('/^cctv-+/', '', $baseSlug) ?? $baseSlug;

        return $stripped !== '' ? $stripped : $baseSlug;
    }

    /**
     * Scope query to active public service areas.
     *
     * @param  Builder<ServiceArea>  $query
     * @return Builder<ServiceArea>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope query to display order.
     *
     * @param  Builder<ServiceArea>  $query
     * @return Builder<ServiceArea>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sequence')->orderBy('name');
    }

    /**
     * @return BelongsTo<User, ServiceArea>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Resolve localized FAQ pairs with area-specific defaults if none are stored.
     *
     * @return list<array{q: string, a: string}>
     */
    public function resolvedFaqs(bool $isIndonesian): array
    {
        $storedFaqs = $isIndonesian ? $this->faqs_ina : $this->faqs_eng;
        if (is_array($storedFaqs)) {
            $filtered = collect($storedFaqs)
                ->filter(fn (mixed $item): bool => is_array($item) && ! empty($item['q']) && ! empty($item['a']))
                ->map(fn (array $item): array => [
                    'q' => (string) $item['q'],
                    'a' => (string) $item['a'],
                ])
                ->values()
                ->all();

            if ($filtered !== []) {
                return $filtered;
            }
        }

        $subAreaList = is_array($this->sub_areas) && $this->sub_areas !== []
            ? implode(', ', $this->sub_areas)
            : $this->name;

        if ($isIndonesian) {
            return [
                [
                    'q' => "Apakah RV CCTV Bali melayani survei gratis dan pasang CCTV di {$this->name}?",
                    'a' => "Ya, tim teknisi lokal RV CCTV Bali melayani survei lokasi gratis dan instalasi CCTV di seluruh area {$this->name} ({$subAreaList}) untuk rumah, vila, toko, maupun kantor.",
                ],
                [
                    'q' => "Berapa harga paket pasang CCTV di {$this->name}?",
                    'a' => "Paket CCTV siap pasang untuk area {$this->name} mulai dari Rp 2 jutaan (2CH) hingga 4CH, 8CH, dan 16CH merk Hikvision, Dahua, HiLook, dan Ezviz — sudah termasuk kamera, DVR/NVR, hard disk, kabel, instalasi, dan setting pantau di HP.",
                ],
                [
                    'q' => "Apakah pemasangan CCTV di {$this->name} bergaransi resmi?",
                    'a' => 'Seluruh perangkat 100% original dengan garansi resmi hingga 2 tahun serta dukungan teknisi purnajual RV CCTV Bali.',
                ],
            ];
        }

        return [
            [
                'q' => "Does RV CCTV Bali provide free site surveys and CCTV installation in {$this->name}?",
                'a' => "Yes, our local Bali technicians cover free on-site surveys and neat CCTV installation across {$this->name} ({$subAreaList}) for villas, homes, shops, and commercial properties.",
            ],
            [
                'q' => "How much does CCTV installation cost in {$this->name}, Bali?",
                'a' => "Ready-to-install packages in {$this->name} start from Rp 2M range for 2-channel setups up to 4CH, 8CH, and 16CH Hikvision, Dahua, HiLook, and Ezviz systems including hardware, cabling, installation, and smartphone remote viewing.",
            ],
            [
                'q' => "Do CCTV installations in {$this->name} include an official warranty?",
                'a' => 'Every unit is 100% genuine and backed by up to 2 years of official distributor warranty plus responsive local support from RV CCTV Bali.',
            ],
        ];
    }
}
