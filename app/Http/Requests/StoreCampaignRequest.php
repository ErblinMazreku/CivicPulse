<?php

namespace App\Http\Requests;

use App\Enums\VolunteerCategory;
use App\Models\Organization;
use App\Models\Report;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCampaignRequest extends FormRequest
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
            'description' => ['required', 'string', 'max:5000'],
            'category' => ['required', Rule::enum(VolunteerCategory::class)],
            'municipality_id' => ['required', 'integer', Rule::exists('municipalities', 'id')],
            'report_id' => ['nullable', 'integer', Rule::exists('reports', 'id')],
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('municipality_id')) {
                    return;
                }

                $organization = $this->route('organization');
                $municipalityId = $this->integer('municipality_id');

                if (! $organization instanceof Organization
                    || ! $organization->municipalities()->whereKey($municipalityId)->exists()) {
                    $validator->errors()->add('municipality_id', __('volunteer.campaigns.validation.municipality_not_served'));

                    return;
                }

                if (
                    $this->filled('report_id')
                    && ! $validator->errors()->has('report_id')
                    && ($report = Report::query()->find($this->integer('report_id'))) !== null
                    && $report->municipality_id !== null
                    && (int) $report->municipality_id !== $municipalityId
                ) {
                    $validator->errors()->add('report_id', __('volunteer.campaigns.validation.report_municipality_mismatch'));
                }
            },
        ];
    }
}
