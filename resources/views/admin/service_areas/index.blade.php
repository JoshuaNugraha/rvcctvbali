@extends('layouts.admin')

@section('title', 'Service Areas (SEO)')

@section('content')
<div class="d-flex flex-column gap-4">
    <div class="shell-header">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: var(--burgundy-900);">Bali Service Areas (Local SEO)</h1>
        </div>
    </div>

    <div class="content-card">
        <div class="content-card-header">
            <div class="shell-actions">
                <a href="{{ route('admin.service-areas.create') }}" class="btn btn-primary">
                    <svg viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>Add</span>
                </a>
            </div>
            <span class="badge badge-info">{{ $serviceAreaList->count() }} Areas</span>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="service-areas-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th scope="col">Seq</th>
                        <th scope="col">Area Name &amp; URL</th>
                        <th scope="col">Region</th>
                        <th scope="col">Sub-Areas</th>
                        <th scope="col">Status</th>
                        <th scope="col">Added By</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($serviceAreaList as $areaItem)
                        <tr>
                            <td><strong>#{{ $areaItem->sequence }}</strong></td>
                            <td>
                                <div class="fw-bold" style="color: var(--burgundy-900); font-size: 0.95rem;">
                                    {{ $areaItem->name }}
                                </div>
                                <a href="{{ route('areas.show', ['serviceArea' => $areaItem->slug]) }}" target="_blank" rel="noopener" class="small text-decoration-none">
                                    <code>/cctv-{{ $areaItem->slug }}</code>
                                </a>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $areaItem->region_label ?: 'Bali' }}</span>
                            </td>
                            <td>
                                @if(is_array($areaItem->sub_areas) && count($areaItem->sub_areas) > 0)
                                    <span class="text-muted small">{{ Str::limit(implode(', ', $areaItem->sub_areas), 60) }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($areaItem->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Hidden</span>
                                @endif
                            </td>
                            <td>{{ $areaItem->user?->name ?? 'System' }}</td>
                            <td class="actions-cell">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <a href="{{ route('admin.service-areas.edit', $areaItem->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                    <form
                                        action="{{ route('admin.service-areas.destroy', $areaItem->id) }}"
                                        method="POST"
                                        class="d-inline delete-confirm-form"
                                        data-confirm-title="Delete Service Area?"
                                        data-confirm-text="Are you sure you want to delete '{{ $areaItem->name }}'? Its SEO landing page (/cctv-{{ $areaItem->slug }}) will return 404."
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm badge-danger" style="border-radius: 8px; padding: 0.35rem 0.75rem;">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
