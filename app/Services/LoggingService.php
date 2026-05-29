<?php

namespace App\Services;

use App\Contracts\LoggingServiceInterface;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

class LoggingService implements LoggingServiceInterface
{
    public function log(
        string $action,
        ?User $user = null,
        ?Model $subject = null,
        array $metadata = []
    ): void {
        ActivityLog::create([
            'user_id'      => $user?->id,
            'action'       => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'metadata'     => $metadata ?: null,
            'ip_address'   => Request::ip(),
        ]);
    }
}
