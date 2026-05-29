<?php

namespace App\Http\Requests\Attempt;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAttemptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('submit', $this->route('attempt'));
    }

    public function rules(): array
    {
        return [
            'answers'     => ['required', 'array'],
            'answers.*'   => ['array'],
            'answers.*.*' => ['integer', 'exists:answers,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'answers.required' => 'You must provide answers.',
            'answers.*.*'      => 'Each answer must be a valid answer ID.',
        ];
    }
}
