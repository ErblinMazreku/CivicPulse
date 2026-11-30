<?php

namespace App\Http\Requests;

use App\Enums\VolunteerTaskStatus;
use App\Models\Organization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVolunteerTaskStatusRequest extends FormRequest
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
            'status' => [
                'required',
                Rule::in([
                    VolunteerTaskStatus::Completed->value,
                    VolunteerTaskStatus::Cancelled->value,
                ]),
            ],
        ];
    }
}
