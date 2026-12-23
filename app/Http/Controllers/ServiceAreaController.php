<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceAreasFormRequest;
use App\Models\ServiceArea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ServiceAreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $serviceAreaList = ServiceArea::with('user')->ordered()->get();

        return view('admin.service_areas.index', compact('serviceAreaList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $serviceAreaRecord = new ServiceArea([
            'is_active' => true,
            'sequence' => (ServiceArea::max('sequence') ?? 0) + 1,
        ]);
        $isEditMode = false;

        return view('admin.service_areas.form', compact('serviceAreaRecord', 'isEditMode'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ServiceAreasFormRequest $request): RedirectResponse
    {
        ServiceArea::create($this->buildPayloadFromValidated($request->validated()));

        return redirect()->route('admin.service-areas.index')
            ->with('successMessage', 'Service area created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceArea $serviceArea): View
    {
        $serviceAreaRecord = $serviceArea->load('user');
        $isEditMode = true;

        return view('admin.service_areas.form', compact('serviceAreaRecord', 'isEditMode'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceArea $serviceArea): View
    {
        $serviceAreaRecord = $serviceArea;
        $isEditMode = true;

        return view('admin.service_areas.form', compact('serviceAreaRecord', 'isEditMode'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ServiceAreasFormRequest $request, ServiceArea $serviceArea): RedirectResponse
    {
        $serviceArea->update($this->buildPayloadFromValidated($request->validated()));

        return redirect()->route('admin.service-areas.index')
            ->with('successMessage', 'Service area updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceArea $serviceArea): RedirectResponse
    {
        $serviceArea->delete();

        return redirect()->route('admin.service-areas.index')
            ->with('successMessage', 'Service area deleted successfully.');
    }

    /**
     * Normalize validated request input into ServiceArea persistence attributes.
     *
     * @param  array<string, mixed>  $validatedData
     * @return array<string, mixed>
     */
    private function buildPayloadFromValidated(array $validatedData): array
    {
        $subAreas = collect(explode(',', (string) ($validatedData['sub_areas_text'] ?? '')))
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return [
            'name' => $validatedData['name'],
            'slug' => $validatedData['slug'],
            'sequence' => (int) ($validatedData['sequence'] ?? 0),
            'region_label' => $validatedData['region_label'] ?? null,
            'sub_areas' => $subAreas,
            'headline_ina' => $validatedData['headline_ina'] ?? null,
            'headline_eng' => $validatedData['headline_eng'] ?? null,
            'meta_title_ina' => $validatedData['meta_title_ina'] ?? null,
            'meta_title_eng' => $validatedData['meta_title_eng'] ?? null,
            'meta_description_ina' => $validatedData['meta_description_ina'] ?? null,
            'meta_description_eng' => $validatedData['meta_description_eng'] ?? null,
            'property_types_ina' => $validatedData['property_types_ina'] ?? null,
            'property_types_eng' => $validatedData['property_types_eng'] ?? null,
            'technical_focus_ina' => $validatedData['technical_focus_ina'] ?? null,
            'technical_focus_eng' => $validatedData['technical_focus_eng'] ?? null,
            'response_time_ina' => $validatedData['response_time_ina'] ?? null,
            'response_time_eng' => $validatedData['response_time_eng'] ?? null,
            'description_ina' => $validatedData['description_ina'] ?? null,
            'description_eng' => $validatedData['description_eng'] ?? null,
            'faqs_ina' => $this->normalizeFaqRows($validatedData['faqs_ina'] ?? []),
            'faqs_eng' => $this->normalizeFaqRows($validatedData['faqs_eng'] ?? []),
            'is_active' => (bool) ($validatedData['is_active'] ?? false),
            'user_id' => Auth::id(),
        ];
    }

    /**
     * Filter and re-index non-empty FAQ question/answer pairs.
     *
     * @param  array<int|string, mixed>  $rows
     * @return list<array{q: string, a: string}>
     */
    private function normalizeFaqRows(array $rows): array
    {
        return collect($rows)
            ->filter(fn (mixed $row): bool => is_array($row) && trim((string) ($row['q'] ?? '')) !== '' && trim((string) ($row['a'] ?? '')) !== '')
            ->map(fn (array $row): array => [
                'q' => trim((string) $row['q']),
                'a' => trim((string) $row['a']),
            ])
            ->values()
            ->all();
    }
}
