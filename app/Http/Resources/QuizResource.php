<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'description'     => $this->description,
            'is_active'       => $this->is_active,
            'time_limit'      => $this->time_limit,
            'pass_score'      => $this->pass_score,
            'creator'         => $this->whenLoaded('creator', fn() => [
                'id'   => $this->creator->id,
                'name' => $this->creator->name,
            ]),
            'category'        => $this->whenLoaded('category', fn() => $this->category ? [
                'id'   => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ] : null),
            'questions'       => QuestionResource::collection($this->whenLoaded('questions')),
            'questions_count' => $this->when(isset($this->questions_count), $this->questions_count),
            'attempts_count'  => $this->when(isset($this->attempts_count), $this->attempts_count),
            'created_at'      => $this->created_at,
        ];
    }
}
