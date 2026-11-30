<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('changeRole', $this->route('user')) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'role' => ['required', Rule::enum(UserRole::class)],
            'municipality_id' => [
                'nullable',
                'integer',
                'exists:municipalities,id',
                'required_if:role,municipality_admin',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => __('admin.validation.role_required'),
            'role.enum' => __('admin.validation.role_invalid'),
            'municipality_id.required_if' => __('admin.validation.municipality_required_for_role'),
            'municipality_id.exists' => __('admin.validation.municipality_invalid'),
        ];
    }
}
