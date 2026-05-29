<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnswerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();

        return [
            'id'          => $this->id,
            'answer_text' => $this->answer_text,
            'order'       => $this->order,
            // Only reveal correctness to admin/tester managing the quiz — never during a quiz attempt
            'is_correct'  => $this->when(
                $user && ($user->isAdmin() || $user->isTester()),
                $this->is_correct
            ),
        ];
    }
}
