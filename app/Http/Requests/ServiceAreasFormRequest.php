<?php

namespace App\Http\Requests;

use App\Models\ServiceArea;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceAreasFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize slug and active state before validating.
     */
    protected function prepareForValidation(): void
    {
        $name = (string) $this->input('name', '');
        $rawSlug = $this->input('slug');
        $normalizedSlug = ServiceArea::normalizeSlug(
            is_string($rawSlug) ? $rawSlug : null,
            $name
        );

        $this->merge([
            'slug' => $normalizedSlug,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $routeArea = $this->route('service_area');
        $ignoreId = $routeArea instanceof ServiceArea ? $routeArea->id : $routeArea;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/', Rule::unique('service_areas', 'slug')->ignore($ignoreId)],
            'sequence' => ['nullable', 'integer', 'min:0'],
            'region_label' => ['nullable', 'string', 'max:255'],
            'sub_areas_text' => ['nullable', 'string', 'max:1000'],
            'headline_ina' => ['nullable', 'string', 'max:255'],
            'headline_eng' => ['nullable', 'string', 'max:255'],
            'meta_title_ina' => ['nullable', 'string', 'max:255'],
            'meta_title_eng' => ['nullable', 'string', 'max:255'],
            'meta_description_ina' => ['nullable', 'string', 'max:500'],
            'meta_description_eng' => ['nullable', 'string', 'max:500'],
            'property_types_ina' => ['nullable', 'string', 'max:255'],
            'property_types_eng' => ['nullable', 'string', 'max:255'],
            'technical_focus_ina' => ['nullable', 'string', 'max:255'],
            'technical_focus_eng' => ['nullable', 'string', 'max:255'],
            'response_time_ina' => ['nullable', 'string', 'max:255'],
            'response_time_eng' => ['nullable', 'string', 'max:255'],
            'description_ina' => ['nullable', 'string'],
            'description_eng' => ['nullable', 'string'],
            'faqs_ina' => ['nullable', 'array'],
            'faqs_ina.*.q' => ['nullable', 'string', 'max:500'],
            'faqs_ina.*.a' => ['nullable', 'string', 'max:1500'],
            'faqs_eng' => ['nullable', 'array'],
            'faqs_eng.*.q' => ['nullable', 'string', 'max:500'],
            'faqs_eng.*.a' => ['nullable', 'string', 'max:1500'],
            'is_active' => ['boolean'],
        ];
    }
}
