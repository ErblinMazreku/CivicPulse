<?php

namespace App\Http\Requests;

use App\Enums\VolunteerHoursSubmissionStatus;
use App\Models\Organization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewVolunteerHoursRequest extends FormRequest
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
            'decision' => [
                'required',
                Rule::in([
                    VolunteerHoursSubmissionStatus::Approved->value,
                    VolunteerHoursSubmissionStatus::Rejected->value,
                ]),
            ],
        ];
    }
}
