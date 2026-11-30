<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateOrganizationProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('update', $this->route('organization'));

        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:3000'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:32'],
            'website' => ['nullable', 'url', 'max:255'],
            'municipality_ids' => ['required', 'array', 'min:1'],
            'municipality_ids.*' => ['required', 'integer', 'distinct', Rule::exists('municipalities', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('organizations.validation.name_required'),
            'description.required' => __('organizations.validation.description_required'),
            'contact_email.required' => __('organizations.validation.contact_email_required'),
            'contact_email.email' => __('organizations.validation.contact_email_invalid'),
            'website.url' => __('organizations.validation.website_invalid'),
            'municipality_ids.required' => __('organizations.validation.service_area_required'),
            'municipality_ids.min' => __('organizations.validation.service_area_required'),
            'municipality_ids.*.exists' => __('organizations.validation.service_area_invalid'),
        ];
    }
}
