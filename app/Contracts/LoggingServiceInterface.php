<?php

namespace App\Contracts;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

interface LoggingServiceInterface
{
    public function log(
        string $action,
        ?User $user = null,
        ?Model $subject = null,
        array $metadata = []
    ): void;
}
