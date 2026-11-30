<?php

namespace App\Http\Requests;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\VolunteerProfileStatus;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\VolunteerProfile;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignVolunteerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $organization = $this->route('organization');

        return $organization instanceof Organization
            && ($this->user()?->can('manage', $organization) ?? false);
    }

    public function rules(): array
    {
        return [
            'volunteer_profile_id' => ['required', 'integer', Rule::exists('volunteer_profiles', 'id')],
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('volunteer_profile_id')) {
                    return;
                }

                $organization = $this->route('organization');
                $profile = VolunteerProfile::query()
                    ->with('user:id,is_active,email_verified_at')
                    ->find($this->integer('volunteer_profile_id'));

                if (! $organization instanceof Organization || $profile === null) {
                    return;
                }

                $hasVerifiedAccount = $profile->status === VolunteerProfileStatus::Verified
                    && $profile->user->is_active
                    && $profile->user->hasVerifiedEmail();
                $isActiveVolunteerMember = OrganizationMembership::query()
                    ->where('organization_id', $organization->getKey())
                    ->where('user_id', $profile->user_id)
                    ->where('role', OrganizationMembershipRole::Volunteer->value)
                    ->where('status', OrganizationMembershipStatus::Active->value)
                    ->exists();

                if (! $hasVerifiedAccount || ! $isActiveVolunteerMember) {
                    $validator->errors()->add(
                        'volunteer_profile_id',
                        __('volunteer.task_management.member_not_available'),
                    );
                }
            },
        ];
    }
}
