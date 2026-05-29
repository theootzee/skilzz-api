<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'action'       => $this->action,
            'user'         => $this->whenLoaded('user', fn() => $this->user ? [
                'id'        => $this->user->id,
                'full_name' => $this->user->full_name,
                'email'     => $this->user->email,
            ] : null),
            'subject_type' => $this->subject_type
                ? class_basename($this->subject_type)
                : null,
            'subject_id'   => $this->subject_id,
            'metadata'     => $this->metadata,
            'ip_address'   => $this->ip_address,
            'created_at'   => $this->created_at,
        ];
    }
}
