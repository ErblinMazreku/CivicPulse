<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

class StoreMunicipalityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(UserRole::SuperAdmin) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120', 'unique:municipalities,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('admin.validation.municipality_name_required'),
            'name.max' => __('admin.validation.municipality_name_too_long'),
            'name.unique' => __('admin.validation.municipality_name_taken'),
        ];
    }
}
