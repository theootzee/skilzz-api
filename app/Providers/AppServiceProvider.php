<?php

namespace App\Providers;

use App\Contracts\AttemptServiceInterface;
use App\Contracts\AuthServiceInterface;
use App\Contracts\CategoryServiceInterface;
use App\Contracts\LoggingServiceInterface;
use App\Contracts\QuestionServiceInterface;
use App\Contracts\QuizServiceInterface;
use App\Contracts\UserServiceInterface;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Policies\QuizAttemptPolicy;
use App\Policies\QuizPolicy;
use App\Services\AttemptService;
use App\Services\AuthService;
use App\Services\CategoryService;
use App\Services\LoggingService;
use App\Services\QuestionService;
use App\Services\QuizService;
use App\Services\UserService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LoggingServiceInterface::class, LoggingService::class);
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(QuizServiceInterface::class, QuizService::class);
        $this->app->bind(QuestionServiceInterface::class, QuestionService::class);
        $this->app->bind(AttemptServiceInterface::class, AttemptService::class);
        $this->app->bind(CategoryServiceInterface::class, CategoryService::class);
    }

    public function boot(): void
    {
        Gate::policy(Quiz::class, QuizPolicy::class);
        Gate::policy(QuizAttempt::class, QuizAttemptPolicy::class);

        // Admin — samo upravljanje korisnicima
        Gate::define('manage-users', fn(User $user) => $user->isAdmin());

        // Tester — kvizovi i kategorije
        Gate::define('manage-categories', fn(User $user) => $user->isTester());
        Gate::define('create-quiz',       fn(User $user) => $user->isTester());
    }
}
