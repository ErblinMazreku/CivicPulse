<?php

namespace App\Http\Requests;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateOrganizationMembershipRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('manageMembers', $this->route('organization'));

        return true;
    }

    public function rules(): array
    {
        return [
            'role' => ['required', Rule::enum(OrganizationMembershipRole::class)],
            'status' => [
                'required',
                Rule::in([
                    OrganizationMembershipStatus::Active->value,
                    OrganizationMembershipStatus::Suspended->value,
                    OrganizationMembershipStatus::Removed->value,
                ]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => __('organizations.validation.member_role_required'),
            'role.enum' => __('organizations.validation.member_role_invalid'),
            'status.required' => __('organizations.validation.member_status_required'),
            'status.in' => __('organizations.validation.member_status_invalid'),
        ];
    }
}
