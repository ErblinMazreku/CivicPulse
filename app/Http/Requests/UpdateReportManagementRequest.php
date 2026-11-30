<?php

namespace App\Http\Requests;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportManagementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('report')) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(ReportStatus::class)],
            'priority' => ['required', Rule::enum(ReportPriority::class)],
            'municipality_id' => ['nullable', 'integer', 'exists:municipalities,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => __('admin.validation.status_required'),
            'status.enum' => __('admin.validation.status_invalid'),
            'priority.required' => __('admin.validation.priority_required'),
            'priority.enum' => __('admin.validation.priority_invalid'),
            'municipality_id.exists' => __('admin.validation.municipality_invalid'),
        ];
    }
}
