<?php

namespace App\Http\Requests;

use App\Models\Organization;
use App\Models\VolunteerTask;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVolunteerTaskRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'capacity' => ['required', 'integer', 'between:1,50'],
            'skill_ids' => ['nullable', 'array', 'max:10'],
            'skill_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('volunteer_skills', 'id')->where('is_active', true),
            ],
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (
                    $validator->errors()->has('starts_at')
                    || $validator->errors()->has('ends_at')
                    || ! is_string($this->input('starts_at'))
                    || ! is_string($this->input('ends_at'))
                ) {
                    return;
                }

                $startsAt = CarbonImmutable::createFromFormat(
                    'Y-m-d\TH:i',
                    $this->input('starts_at'),
                    VolunteerTask::TIMEZONE,
                );
                $endsAt = CarbonImmutable::createFromFormat(
                    'Y-m-d\TH:i',
                    $this->input('ends_at'),
                    VolunteerTask::TIMEZONE,
                );

                if (! $startsAt->isSameDay($endsAt)) {
                    $validator->errors()->add('ends_at', __('volunteer.task_management.validation.same_day'));
                }

                if (! $endsAt->greaterThan($startsAt)) {
                    $validator->errors()->add('ends_at', __('volunteer.task_management.validation.end_after_start'));
                }
            },
        ];
    }
}
