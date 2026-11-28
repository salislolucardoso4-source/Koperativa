<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class BranchScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if (app()->runningInConsole() && !app()->runningUnitTests()) {
            return;
        }

        if (!Auth::check()) {
            return;
        }

        $user = Auth::user();

        // Check if user is super_admin
        $isSuperAdmin = method_exists($user, 'hasRole') && $user->hasRole('super_admin');

        if ($isSuperAdmin) {
            $activeBranchId = session('active_branch_id');
            if (!empty($activeBranchId) && $activeBranchId !== 'all') {
                $builder->where($model->qualifyColumn('branch_id'), (int) $activeBranchId);
            }
            return;
        }

        // Branch-specific user
        if (!empty($user->branch_id)) {
            $builder->where($model->qualifyColumn('branch_id'), (int) $user->branch_id);
        }
    }
}
