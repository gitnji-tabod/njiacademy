<?php

namespace App\Providers;

use App\Models\ContentAsset;
use App\Models\Course;
use App\Models\Institution;
use App\Models\InstitutionApplication;
use App\Models\User;
use App\Policies\ContentAssetPolicy;
use App\Policies\CoursePolicy;
use App\Policies\InstitutionApplicationPolicy;
use App\Policies\InstitutionPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('super-admin-dashboard', fn (User $user): bool => $user->hasPlatformRole('super_admin'));
        Gate::define('institutions.view', fn (User $user): bool => $user->hasPlatformPermission('institutions.view'));
        Gate::define('institutions.review', fn (User $user): bool => $user->hasPlatformPermission('institutions.review'));
        Gate::define('manager-dashboard', fn (User $user): bool => $user->hasPlatformRole('content_manager'));
        Gate::define('academics.manage', fn (User $user): bool => $user->hasPlatformPermission('academics.manage'));
        Gate::define('courses.manage', fn (User $user): bool => $user->hasPlatformPermission('courses.manage'));
        Gate::define('content.manage', fn (User $user): bool => $user->hasPlatformPermission('content.manage'));
        Gate::define('content.review', fn (User $user): bool => $user->hasPlatformPermission('content.review'));
        Gate::define('content.publish', fn (User $user): bool => $user->hasPlatformPermission('content.publish'));
        Gate::define('products.manage', fn (User $user): bool => $user->hasPlatformPermission('products.manage'));

        Gate::policy(Institution::class, InstitutionPolicy::class);
        Gate::policy(InstitutionApplication::class, InstitutionApplicationPolicy::class);
        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(ContentAsset::class, ContentAssetPolicy::class);

        RateLimiter::for('login', function (Request $request): Limit {
            $email = $request->input('email');
            $key = Str::transliterate(
                Str::lower(is_string($email) ? $email : '').'|'.$request->ip(),
            );

            return Limit::perMinute(5)->by($key);
        });
    }
}
