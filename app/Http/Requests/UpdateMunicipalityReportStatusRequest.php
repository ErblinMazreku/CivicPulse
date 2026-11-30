<?php

namespace App\Http\Requests;

use App\Enums\ReportStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMunicipalityReportStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('updateMunicipalityStatus', $this->route('report')) ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(ReportStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => __('admin.validation.status_required'),
            'status.enum' => __('admin.validation.status_invalid'),
        ];
    }
}
