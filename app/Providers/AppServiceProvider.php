<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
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
        Paginator::useBootstrapFive();

        // Super-admin bypass for the manual RBAC Gates defined by
        // PermissionMiddleware (Gate::define dynamic permissions).
        Gate::before(function ($user, $ability) {
            if ($user instanceof User && $user->isSuperAdmin()) {
                return true;
            }

            return null;
        });

        View::share('appName', config('app.name', 'School ERP'));

        // Custom Blade directive to render Khmer/English dynamic copy:
        // @t('admin.dashboard') -> <span data-i18n="admin.dashboard">{{ __('admin.dashboard') }}</span>
        Blade::directive('t', function ($expression) {
            return "<span data-i18n=<?php echo e($expression); ?>><?php echo e(__($expression)); ?></span>";
        });
    }
}
