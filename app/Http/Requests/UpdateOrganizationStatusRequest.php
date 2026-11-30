<?php

namespace App\Http\Requests;

use App\Enums\OrganizationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateOrganizationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('review', $this->route('organization'));

        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(OrganizationStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => __('admin.validation.status_required'),
            'status.enum' => __('admin.validation.status_invalid'),
        ];
    }
}
