<?php

namespace App\Http\Requests;

use App\Enums\VolunteerProfileStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateVolunteerProfileStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('review', $this->route('volunteerProfile'));

        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(VolunteerProfileStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => __('volunteer.validation.status_required'),
            'status.enum' => __('volunteer.validation.status_invalid'),
        ];
    }
}
