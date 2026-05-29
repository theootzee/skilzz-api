<?php

namespace App\Services;

use App\Contracts\QuestionServiceInterface;
use App\Models\Answer;
use App\Models\Question;
use App\Models\Quiz;

class QuestionService implements QuestionServiceInterface
{
    public function create(Quiz $quiz, array $data): Question
    {
        $question = $quiz->questions()->create([
            'question_text' => $data['question_text'],
            'type'          => $data['type'] ?? 'single',
            'points'        => $data['points'] ?? 1,
            'order'         => $data['order'] ?? ($quiz->questions()->max('order') + 1),
        ]);

        foreach ($data['answers'] ?? [] as $index => $answerData) {
            $question->answers()->create([
                'answer_text' => $answerData['answer_text'],
                'is_correct'  => $answerData['is_correct'] ?? false,
                'order'       => $answerData['order'] ?? $index,
            ]);
        }

        return $question->load('answers');
    }

    public function update(Question $question, array $data): Question
    {
        $question->update([
            'question_text' => $data['question_text'] ?? $question->question_text,
            'type'          => $data['type'] ?? $question->type,
            'points'        => $data['points'] ?? $question->points,
            'order'         => $data['order'] ?? $question->order,
        ]);

        if (isset($data['answers'])) {
            $question->answers()->delete();

            foreach ($data['answers'] as $index => $answerData) {
                $question->answers()->create([
                    'answer_text' => $answerData['answer_text'],
                    'is_correct'  => $answerData['is_correct'] ?? false,
                    'order'       => $answerData['order'] ?? $index,
                ]);
            }
        }

        return $question->load('answers');
    }

    public function delete(Question $question): void
    {
        $question->delete();
    }
}
