<?php

declare(strict_types=1);

namespace App\Providers;

require_once app_path('helpers.php');

use App\Repositories\Contracts\AccountingRepositoryInterface;
use App\Repositories\Contracts\LoanRepositoryInterface;
use App\Repositories\Contracts\MemberRepositoryInterface;
use App\Repositories\Contracts\SavingRepositoryInterface;
use App\Repositories\Eloquent\AccountingRepository;
use App\Repositories\Eloquent\LoanRepository;
use App\Repositories\Eloquent\MemberRepository;
use App\Repositories\Eloquent\SavingRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(MemberRepositoryInterface::class, MemberRepository::class);
        $this->app->bind(SavingRepositoryInterface::class, SavingRepository::class);
        $this->app->bind(LoanRepositoryInterface::class, LoanRepository::class);
        $this->app->bind(AccountingRepositoryInterface::class, AccountingRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFour();

        // Implicitly grant "super_admin" role all permissions
        Gate::before(function ($user, $ability) {
            return method_exists($user, 'hasRole') && $user->hasRole('super_admin') ? true : null;
        });
    }
}
