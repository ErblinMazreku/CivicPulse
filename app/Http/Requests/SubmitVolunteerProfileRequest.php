<?php

namespace App\Http\Requests;

use App\Enums\VolunteerCategory;
use App\Models\VolunteerProfile;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubmitVolunteerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if ($user === null) {
            return false;
        }

        if ($this->isMethod('post')) {
            return $user->can('create', VolunteerProfile::class);
        }

        $profile = $user->volunteerProfile()->first();

        return $profile !== null && $user->can('update', $profile);
    }

    public function rules(): array
    {
        return [
            'bio' => ['nullable', 'string', 'max:2000'],
            'contact_phone' => ['nullable', 'string', 'max:32'],
            'municipality_ids' => ['required', 'array', 'min:1', 'max:20'],
            'municipality_ids.*' => ['required', 'integer', 'distinct', Rule::exists('municipalities', 'id')],
            'skill_ids' => ['nullable', 'array', 'max:20'],
            'skill_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('volunteer_skills', 'id')->where('is_active', true),
            ],
            'service_categories' => ['required', 'array', 'min:1', 'max:8'],
            'service_categories.*' => ['required', 'string', 'distinct', Rule::enum(VolunteerCategory::class)],
            'custom_skills' => ['nullable', 'string', 'max:1000'],
            'availability' => ['required', 'array', 'size:7'],
            'availability.*.day_of_week' => ['required', 'integer', 'between:1,7', 'distinct'],
            'availability.*.start_time' => ['nullable', 'date_format:H:i'],
            'availability.*.end_time' => ['nullable', 'date_format:H:i'],
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $this->validateCustomSkills($validator);
                $this->validateAvailability($validator);
            },
        ];
    }

    public function messages(): array
    {
        return [
            'municipality_ids.required' => __('volunteer.validation.service_area_required'),
            'municipality_ids.min' => __('volunteer.validation.service_area_required'),
            'municipality_ids.max' => __('volunteer.validation.service_area_limit'),
            'municipality_ids.*.exists' => __('volunteer.validation.service_area_invalid'),
            'skill_ids.max' => __('volunteer.validation.skill_limit'),
            'skill_ids.*.exists' => __('volunteer.validation.skill_invalid'),
            'service_categories.required' => __('volunteer.validation.service_category_required'),
            'service_categories.min' => __('volunteer.validation.service_category_required'),
            'service_categories.max' => __('volunteer.validation.service_category_limit'),
            'service_categories.*.enum' => __('volunteer.validation.service_category_invalid'),
            'availability.required' => __('volunteer.validation.availability_required'),
            'availability.size' => __('volunteer.validation.availability_invalid'),
            'availability.*.day_of_week.distinct' => __('volunteer.validation.availability_invalid'),
            'availability.*.start_time.date_format' => __('volunteer.validation.time_invalid'),
            'availability.*.end_time.date_format' => __('volunteer.validation.time_invalid'),
        ];
    }

    private function validateCustomSkills(Validator $validator): void
    {
        $customSkills = $this->input('custom_skills');

        if (! is_string($customSkills) || $customSkills === '') {
            return;
        }

        $skills = array_values(array_filter(
            array_map('trim', preg_split('/[\r\n,]+/u', $customSkills) ?: []),
            fn (string $skill): bool => $skill !== '',
        ));

        if (count($skills) > 10) {
            $validator->errors()->add('custom_skills', __('volunteer.validation.custom_skill_limit'));
        }

        $normalized = [];

        foreach ($skills as $skill) {
            if (Str::length($skill) > 80) {
                $validator->errors()->add('custom_skills', __('volunteer.validation.custom_skill_too_long'));
            }

            $key = Str::lower($skill);

            if (isset($normalized[$key])) {
                $validator->errors()->add('custom_skills', __('volunteer.validation.custom_skill_duplicate'));
                break;
            }

            $normalized[$key] = true;
        }
    }

    private function validateAvailability(Validator $validator): void
    {
        $availability = $this->input('availability', []);

        if (! is_array($availability)) {
            return;
        }

        $activeSlots = 0;

        foreach ($availability as $index => $slot) {
            if (! is_array($slot)) {
                continue;
            }

            $startTime = $slot['start_time'] ?? null;
            $endTime = $slot['end_time'] ?? null;

            if ($startTime === null && $endTime === null) {
                continue;
            }

            $activeSlots++;

            if ($startTime === null || $endTime === null) {
                $validator->errors()->add(
                    "availability.$index.".($startTime === null ? 'start_time' : 'end_time'),
                    __('volunteer.validation.time_pair_required'),
                );

                continue;
            }

            if (
                is_string($startTime)
                && is_string($endTime)
                && preg_match('/^\d{2}:\d{2}$/', $startTime) === 1
                && preg_match('/^\d{2}:\d{2}$/', $endTime) === 1
                && $startTime >= $endTime
            ) {
                $validator->errors()->add(
                    "availability.$index.end_time",
                    __('volunteer.validation.end_time_after_start'),
                );
            }
        }

        if ($activeSlots === 0) {
            $validator->errors()->add('availability', __('volunteer.validation.availability_required'));
        }
    }
}
