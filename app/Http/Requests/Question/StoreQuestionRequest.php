<?php

namespace App\Http\Requests\Question;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageQuestions', $this->route('quiz'));
    }

    public function rules(): array
    {
        return [
            'question_text'         => ['required', 'string'],
            'type'                  => ['required', 'in:single,multiple'],
            'points'                => ['integer', 'min:1'],
            'order'                 => ['integer', 'min:0'],
            'answers'               => ['required', 'array', 'min:2'],
            'answers.*.answer_text' => ['required', 'string'],
            'answers.*.is_correct'  => ['required', 'boolean'],
            'answers.*.order'       => ['integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'answers.min' => 'A question must have at least 2 answers.',
        ];
    }
}
