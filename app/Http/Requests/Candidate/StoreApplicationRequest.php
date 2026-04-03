<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isCandidate();
    }

    public function rules(): array
    {
        $rules = [
            'cover_letter' => ['nullable', 'string', 'max:5000'],
        ];

        if (!$this->user()->cv_path) {
            $rules['cv'] = ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'];
        } else {
            $rules['cv'] = ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'cv.required' => 'Please upload a CV or add one to your profile first.',
            'cv.max' => 'The CV file must not be larger than 5MB.',
            'cv.mimes' => 'The CV must be a PDF, DOC, or DOCX file.',
        ];
    }
}