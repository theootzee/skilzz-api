<?php

namespace App\Http\Requests\Question;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageQuestions', $this->route('question')->quiz);
    }

    public function rules(): array
    {
        return [
            'question_text'         => ['sometimes', 'string'],
            'type'                  => ['sometimes', 'in:single,multiple'],
            'points'                => ['integer', 'min:1'],
            'order'                 => ['integer', 'min:0'],
            'answers'               => ['sometimes', 'array', 'min:2'],
            'answers.*.answer_text' => ['required_with:answers', 'string'],
            'answers.*.is_correct'  => ['required_with:answers', 'boolean'],
            'answers.*.order'       => ['integer', 'min:0'],
        ];
    }
}
