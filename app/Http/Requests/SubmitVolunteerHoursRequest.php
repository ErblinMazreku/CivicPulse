<?php

namespace App\Http\Requests;

use App\Models\VolunteerTaskAssignment;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class SubmitVolunteerHoursRequest extends FormRequest
{
    public function authorize(): bool
    {
        $assignment = $this->route('assignment');

        return $assignment instanceof VolunteerTaskAssignment
            && ($this->user()?->can('submitHours', $assignment) ?? false);
    }

    public function rules(): array
    {
        return [
            'hours' => ['required', 'numeric', 'gt:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('hours') || ! is_numeric($this->input('hours'))) {
                    return;
                }

                $assignment = $this->route('assignment');
                $maximumHours = $assignment->task->starts_at->diffInMinutes($assignment->task->ends_at) / 60;

                if ((float) $this->input('hours') > $maximumHours) {
                    $validator->errors()->add(
                        'hours',
                        __('volunteer.hours.validation.exceeds_task_duration'),
                    );
                }
            },
        ];
    }
}
