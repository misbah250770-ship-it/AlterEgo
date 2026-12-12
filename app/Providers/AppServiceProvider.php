<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Post;
use App\Models\Quiz;
use App\Models\Thread;
use App\Policies\CoursePolicy;
use App\Policies\PostPolicy;
use App\Policies\QuizPolicy;
use App\Policies\ThreadPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');

            // Auto-initialize managed MySQL tables and seed data on first Edge boot
            if (! $this->app->runningInConsole() && config('database.default') === 'mysql') {
                try {
                    if (! Schema::hasTable('users') || ! Schema::hasTable('sessions')) {
                        Artisan::call('migrate', ['--force' => true]);
                        Artisan::call('db:seed', ['--force' => true]);
                    }
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }

        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(Quiz::class, QuizPolicy::class);
        Gate::policy(Thread::class, ThreadPolicy::class);
        Gate::policy(Post::class, PostPolicy::class);

        RateLimiter::for('forum', function (Request $request) {
            return Limit::perMinute(15)->by($request->user()?->id ?: $request->ip());
        });

        View::share('audioAvailable', file_exists(public_path('audio/what-if-i-call.mp3')));
    }
}
