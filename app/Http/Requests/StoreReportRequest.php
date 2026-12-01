<?php

namespace App\Http\Requests;

use App\Enums\ReportCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::enum(ReportCategory::class)],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'address' => ['required', 'string', 'max:255'],
            'municipality_id' => ['nullable', 'integer', 'exists:municipalities,id'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
        ];
    }

    /**
     * Get the validation messages for the request.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category.required' => __('Zgjidhni kategorinë e raportimit.'),
            'category.enum' => __('Kategoria e zgjedhur nuk është e vlefshme.'),
            'title.required' => __('Shkruani titullin e raportimit.'),
            'title.max' => __('Titulli nuk mund të ketë më shumë se 180 karaktere.'),
            'description.required' => __('Përshkruani problemin.'),
            'description.min' => __('Përshkrimi duhet të ketë të paktën 20 karaktere.'),
            'description.max' => __('Përshkrimi nuk mund të ketë më shumë se 5000 karaktere.'),
            'address.required' => __('Shkruani vendndodhjen e problemit.'),
            'address.max' => __('Vendndodhja nuk mund të ketë më shumë se 255 karaktere.'),
            'municipality_id.exists' => __('reports.validation.municipality_exists'),
            'latitude.numeric' => __('Gjerësia gjeografike duhet të jetë numër.'),
            'latitude.between' => __('Gjerësia gjeografike duhet të jetë mes -90 dhe 90.'),
            'latitude.required_with' => __('Plotësoni të dy koordinatat ose lërini bosh.'),
            'longitude.numeric' => __('Gjatësia gjeografike duhet të jetë numër.'),
            'longitude.between' => __('Gjatësia gjeografike duhet të jetë mes -180 dhe 180.'),
            'longitude.required_with' => __('Plotësoni të dy koordinatat ose lërini bosh.'),
        ];
    }
}
