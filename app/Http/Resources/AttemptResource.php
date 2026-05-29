<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttemptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'status'       => $this->status,
            'score'        => $this->score,
            'max_score'    => $this->max_score,
            'percentage'   => $this->percentage,
            'passed'       => $this->when($this->status === 'completed', $this->passed),
            'started_at'   => $this->started_at,
            'completed_at' => $this->completed_at,
            'quiz'         => $this->whenLoaded('quiz', fn() => [
                'id'         => $this->quiz->id,
                'title'      => $this->quiz->title,
                'pass_score' => $this->quiz->pass_score,
            ]),
            'user'         => $this->whenLoaded('user', fn() => [
                'id'    => $this->user->id,
                'name'  => $this->user->name,
                'email' => $this->user->email,
            ]),
        ];
    }
}
