<?php

namespace App\Http\Requests;

use App\Enums\OrganizationMembershipRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreOrganizationMembershipRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('manageMembers', $this->route('organization'));

        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255', 'exists:users,email'],
            'role' => ['required', Rule::enum(OrganizationMembershipRole::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => __('organizations.validation.member_email_required'),
            'email.email' => __('organizations.validation.member_email_invalid'),
            'email.exists' => __('organizations.validation.member_not_found'),
            'role.required' => __('organizations.validation.member_role_required'),
            'role.enum' => __('organizations.validation.member_role_invalid'),
        ];
    }
}
