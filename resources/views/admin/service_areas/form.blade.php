@extends('layouts.admin')

@section('title', $isEditMode ? 'Edit Service Area' : 'Add Service Area')

@section('content')
@php
    $subAreasValue = old(
        'sub_areas_text',
        is_array($serviceAreaRecord->sub_areas) ? implode(', ', $serviceAreaRecord->sub_areas) : ''
    );
    $faqsInaRows = old('faqs_ina', is_array($serviceAreaRecord->faqs_ina) ? $serviceAreaRecord->faqs_ina : []);
    while (count($faqsInaRows) < 2) {
        $faqsInaRows[] = ['q' => '', 'a' => ''];
    }
    $faqsEngRows = old('faqs_eng', is_array($serviceAreaRecord->faqs_eng) ? $serviceAreaRecord->faqs_eng : []);
    while (count($faqsEngRows) < 2) {
        $faqsEngRows[] = ['q' => '', 'a' => ''];
    }
@endphp
<div class="d-flex flex-column gap-4">
    <div class="shell-header">
        <div class="shell-actions">
            <a href="{{ route('admin.service-areas.index') }}" class="btn btn-warning">
                <svg viewBox="0 0 24 24">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Back</span>
            </a>
        </div>
    </div>

    <div class="content-card">
        <div class="content-card-header">
            <div>
                <h2 class="card-heading">{{ $isEditMode ? 'Service Area Details (#' . $serviceAreaRecord->id . ')' : 'Service Area Information Form' }}</h2>
            </div>
        </div>

        <div class="content-card-body">
            <form action="{{ $isEditMode ? route('admin.service-areas.update', $serviceAreaRecord->id) : route('admin.service-areas.store') }}" method="POST" class="d-flex flex-column gap-3">
                @csrf
                @if($isEditMode)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="areaNameInput" class="form-label">Area Name <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="areaNameInput"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $serviceAreaRecord->name) }}"
                                placeholder="e.g., Uluwatu"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="areaSlugInput" class="form-label">URL Slug <span class="text-muted fw-normal">(becomes /cctv-{slug})</span></label>
                            <input
                                type="text"
                                id="areaSlugInput"
                                name="slug"
                                class="form-control @error('slug') is-invalid @enderror"
                                value="{{ old('slug', $serviceAreaRecord->slug) }}"
                                placeholder="e.g., uluwatu"
                            >
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="areaSequenceInput" class="form-label">Sequence</label>
                            <input
                                type="number"
                                id="areaSequenceInput"
                                name="sequence"
                                class="form-control @error('sequence') is-invalid @enderror"
                                value="{{ old('sequence', $serviceAreaRecord->sequence ?? 0) }}"
                                min="0"
                            >
                            @error('sequence')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input
                                type="checkbox"
                                class="form-check-input"
                                id="areaIsActiveSwitch"
                                name="is_active"
                                value="1"
                                {{ old('is_active', $serviceAreaRecord->is_active ?? true) ? 'checked' : '' }}
                            >
                            <label class="form-check-label fw-semibold" for="areaIsActiveSwitch">Active (Indexed)</label>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="areaRegionLabelInput" class="form-label">Region Label</label>
                            <input
                                type="text"
                                id="areaRegionLabelInput"
                                name="region_label"
                                class="form-control @error('region_label') is-invalid @enderror"
                                value="{{ old('region_label', $serviceAreaRecord->region_label) }}"
                                placeholder="e.g., Bali Selatan • Bukit Peninsula"
                            >
                            @error('region_label')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="form-group">
                            <label for="areaSubAreasInput" class="form-label">Covered Sub-Areas <span class="text-muted fw-normal">(Comma-separated)</span></label>
                            <input
                                type="text"
                                id="areaSubAreasInput"
                                name="sub_areas_text"
                                class="form-control @error('sub_areas_text') is-invalid @enderror"
                                value="{{ $subAreasValue }}"
                                placeholder="e.g., Uluwatu, Pecatu, Ungasan, Labuan Sait, Bingin"
                            >
                            @error('sub_areas_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-2 border-top">
                    <h3 class="h6 fw-bold mb-3" style="color: var(--burgundy-900);">SEO Titles, Headlines &amp; Meta Descriptions</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="areaHeadlineInaInput" class="form-label">H1 Headline (Indonesian)</label>
                            <input type="text" id="areaHeadlineInaInput" name="headline_ina" class="form-control @error('headline_ina') is-invalid @enderror" value="{{ old('headline_ina', $serviceAreaRecord->headline_ina) }}" placeholder="Jasa Pasang & Paket CCTV Uluwatu Murah Bergaransi — RV CCTV Bali">
                            @error('headline_ina')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="areaHeadlineEngInput" class="form-label">H1 Headline (English)</label>
                            <input type="text" id="areaHeadlineEngInput" name="headline_eng" class="form-control @error('headline_eng') is-invalid @enderror" value="{{ old('headline_eng', $serviceAreaRecord->headline_eng) }}" placeholder="CCTV Installation Uluwatu Bali — Official Warranty | RV CCTV Bali">
                            @error('headline_eng')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="areaMetaTitleInaInput" class="form-label">SEO Meta Title (Indonesian)</label>
                            <input type="text" id="areaMetaTitleInaInput" name="meta_title_ina" class="form-control @error('meta_title_ina') is-invalid @enderror" value="{{ old('meta_title_ina', $serviceAreaRecord->meta_title_ina) }}" placeholder="Pasang CCTV Uluwatu Murah Bergaransi | RV CCTV Bali">
                            @error('meta_title_ina')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="areaMetaTitleEngInput" class="form-label">SEO Meta Title (English)</label>
                            <input type="text" id="areaMetaTitleEngInput" name="meta_title_eng" class="form-control @error('meta_title_eng') is-invalid @enderror" value="{{ old('meta_title_eng', $serviceAreaRecord->meta_title_eng) }}" placeholder="CCTV Installation Uluwatu & Pecatu Bali | RV CCTV Bali">
                            @error('meta_title_eng')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="areaMetaDescInaInput" class="form-label">SEO Meta Description (Indonesian)</label>
                            <textarea id="areaMetaDescInaInput" name="meta_description_ina" rows="2" class="form-control @error('meta_description_ina') is-invalid @enderror">{{ old('meta_description_ina', $serviceAreaRecord->meta_description_ina) }}</textarea>
                            @error('meta_description_ina')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="areaMetaDescEngInput" class="form-label">SEO Meta Description (English)</label>
                            <textarea id="areaMetaDescEngInput" name="meta_description_eng" rows="2" class="form-control @error('meta_description_eng') is-invalid @enderror">{{ old('meta_description_eng', $serviceAreaRecord->meta_description_eng) }}</textarea>
                            @error('meta_description_eng')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="pt-2 border-top">
                    <h3 class="h6 fw-bold mb-3" style="color: var(--burgundy-900);">Local Technical Highlights</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="areaPropTypesInaInput" class="form-label">Properties Served (Indonesian)</label>
                            <input type="text" id="areaPropTypesInaInput" name="property_types_ina" class="form-control" value="{{ old('property_types_ina', $serviceAreaRecord->property_types_ina) }}" placeholder="Villa Tebing, Resort Mewah, Beach Club">
                        </div>
                        <div class="col-md-6">
                            <label for="areaPropTypesEngInput" class="form-label">Properties Served (English)</label>
                            <input type="text" id="areaPropTypesEngInput" name="property_types_eng" class="form-control" value="{{ old('property_types_eng', $serviceAreaRecord->property_types_eng) }}" placeholder="Cliffside Villas, Boutique Resorts, Beach Clubs">
                        </div>

                        <div class="col-md-6">
                            <label for="areaTechFocusInaInput" class="form-label">Technical Focus (Indonesian)</label>
                            <input type="text" id="areaTechFocusInaInput" name="technical_focus_ina" class="form-control" value="{{ old('technical_focus_ina', $serviceAreaRecord->technical_focus_ina) }}" placeholder="Kamera IP67 Anti-Korosi Garam Laut & ColorVu">
                        </div>
                        <div class="col-md-6">
                            <label for="areaTechFocusEngInput" class="form-label">Technical Focus (English)</label>
                            <input type="text" id="areaTechFocusEngInput" name="technical_focus_eng" class="form-control" value="{{ old('technical_focus_eng', $serviceAreaRecord->technical_focus_eng) }}" placeholder="Salt-Air Resistant IP67 Cameras & ColorVu Night Vision">
                        </div>

                        <div class="col-md-6">
                            <label for="areaResponseInaInput" class="form-label">Survey &amp; Dispatch Note (Indonesian)</label>
                            <input type="text" id="areaResponseInaInput" name="response_time_ina" class="form-control" value="{{ old('response_time_ina', $serviceAreaRecord->response_time_ina) }}" placeholder="Survei Terjadwal & Pasang Cepat Area Bukit">
                        </div>
                        <div class="col-md-6">
                            <label for="areaResponseEngInput" class="form-label">Survey &amp; Dispatch Note (English)</label>
                            <input type="text" id="areaResponseEngInput" name="response_time_eng" class="form-control" value="{{ old('response_time_eng', $serviceAreaRecord->response_time_eng) }}" placeholder="Scheduled Free Survey & Bukit Dispatch">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="areaDescriptionInaInput" class="form-label">Localized Content (Indonesian)</label>
                    <textarea id="areaDescriptionInaInput" name="description_ina" rows="6" class="form-control tinymce-editor @error('description_ina') is-invalid @enderror">{{ old('description_ina', $serviceAreaRecord->description_ina) }}</textarea>
                    @error('description_ina')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="areaDescriptionEngInput" class="form-label">Localized Content (English)</label>
                    <textarea id="areaDescriptionEngInput" name="description_eng" rows="6" class="form-control tinymce-editor @error('description_eng') is-invalid @enderror">{{ old('description_eng', $serviceAreaRecord->description_eng) }}</textarea>
                    @error('description_eng')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="pt-2 border-top">
                    <h3 class="h6 fw-bold mb-2" style="color: var(--burgundy-900);">Area-Specific FAQs (Optional — auto-generated if empty)</h3>
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <div class="small fw-bold text-muted mb-2">Indonesian FAQs</div>
                            @foreach($faqsInaRows as $idx => $faqRow)
                                <div class="p-3 rounded-3 border bg-light mb-2">
                                    <input type="text" name="faqs_ina[{{ $idx }}][q]" class="form-control form-control-sm mb-2" value="{{ $faqRow['q'] ?? '' }}" placeholder="Question #{{ $idx + 1 }} (ID)">
                                    <textarea name="faqs_ina[{{ $idx }}][a]" rows="2" class="form-control form-control-sm" placeholder="Answer #{{ $idx + 1 }} (ID)">{{ $faqRow['a'] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-lg-6">
                            <div class="small fw-bold text-muted mb-2">English FAQs</div>
                            @foreach($faqsEngRows as $idx => $faqRow)
                                <div class="p-3 rounded-3 border bg-light mb-2">
                                    <input type="text" name="faqs_eng[{{ $idx }}][q]" class="form-control form-control-sm mb-2" value="{{ $faqRow['q'] ?? '' }}" placeholder="Question #{{ $idx + 1 }} (EN)">
                                    <textarea name="faqs_eng[{{ $idx }}][a]" rows="2" class="form-control form-control-sm" placeholder="Answer #{{ $idx + 1 }} (EN)">{{ $faqRow['a'] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('admin.service-areas.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        {{ $isEditMode ? 'Update' : 'Save' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
