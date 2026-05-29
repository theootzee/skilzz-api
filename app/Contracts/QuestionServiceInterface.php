<?php

namespace App\Contracts;

use App\Models\Question;
use App\Models\Quiz;

interface QuestionServiceInterface
{
    public function create(Quiz $quiz, array $data): Question;

    public function update(Question $question, array $data): Question;

    public function delete(Question $question): void;
}
