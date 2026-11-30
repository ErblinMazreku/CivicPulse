<?php

namespace App\Http\Requests;

use App\Enums\VolunteerTaskAssignmentStatus;
use App\Models\VolunteerTaskAssignment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RespondToTaskAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $assignment = $this->route('assignment');

        return $assignment instanceof VolunteerTaskAssignment
            && ($this->user()?->can('respond', $assignment) ?? false);
    }

    public function rules(): array
    {
        return [
            'response' => [
                'required',
                Rule::in([
                    VolunteerTaskAssignmentStatus::Accepted->value,
                    VolunteerTaskAssignmentStatus::Declined->value,
                ]),
            ],
        ];
    }
}
