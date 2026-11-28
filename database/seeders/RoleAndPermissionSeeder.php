<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Branches
            'view branches', 'create branches', 'edit branches',
            // Members
            'view members', 'create members', 'edit members', 'approve members',
            // Savings
            'view savings', 'deposit savings', 'withdraw savings', 'open term deposit',
            // Loans
            'view loans', 'create loans', 'survey loans', 'approve loans', 'reject loans', 'disburse loans', 'receive loan payments',
            // Accounting & Reports
            'view accounting', 'create journal', 'view reports', 'distribute shu',
            // Settings & Users
            'manage users', 'manage roles', 'switch branch',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $branchManager = Role::firstOrCreate(['name' => 'branch_manager', 'guard_name' => 'web']);
        $teller = Role::firstOrCreate(['name' => 'teller', 'guard_name' => 'web']);
        $loanOfficer = Role::firstOrCreate(['name' => 'loan_officer', 'guard_name' => 'web']);
        $auditor = Role::firstOrCreate(['name' => 'auditor', 'guard_name' => 'web']);
        $memberRole = Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);

        // Assign permissions to roles
        $branchManager->syncPermissions([
            'view branches',
            'view members', 'create members', 'edit members', 'approve members',
            'view savings', 'deposit savings', 'withdraw savings', 'open term deposit',
            'view loans', 'create loans', 'survey loans', 'approve loans', 'reject loans', 'disburse loans', 'receive loan payments',
            'view accounting', 'create journal', 'view reports',
        ]);

        $teller->syncPermissions([
            'view members', 'create members',
            'view savings', 'deposit savings', 'withdraw savings',
            'view loans', 'receive loan payments',
        ]);

        $loanOfficer->syncPermissions([
            'view members', 'create members',
            'view loans', 'create loans', 'survey loans',
        ]);

        $auditor->syncPermissions([
            'view branches',
            'view members',
            'view savings',
            'view loans',
            'view accounting',
            'view reports',
        ]);

        $memberRole->syncPermissions([
            'view savings',
            'view loans',
            'create loans',
        ]);

        // Users for each role
        $users = [
            [
                'name' => 'Super Administrator KSP',
                'email' => 'superadmin@koperativa.tl',
                'phone' => '+670 77110001',
                'password' => Hash::make('password'),
                'branch_id' => null,
                'role' => 'super_admin',
            ],
            [
                'name' => 'Mario da Costa (Gerente Dili)',
                'email' => 'manager.dili@koperativa.tl',
                'phone' => '+670 77110002',
                'password' => Hash::make('password'),
                'branch_id' => 1,
                'role' => 'branch_manager',
            ],
            [
                'name' => 'Beatriz Amaral (Teller Dili)',
                'email' => 'teller.dili@koperativa.tl',
                'phone' => '+670 77110003',
                'password' => Hash::make('password'),
                'branch_id' => 1,
                'role' => 'teller',
            ],
            [
                'name' => 'Filomeno Pinto (Loan Officer Dili)',
                'email' => 'loanofficer.dili@koperativa.tl',
                'phone' => '+670 77110004',
                'password' => Hash::make('password'),
                'branch_id' => 1,
                'role' => 'loan_officer',
            ],
            [
                'name' => 'Dr. Joao Baptista (Auditor Internu)',
                'email' => 'auditor@koperativa.tl',
                'phone' => '+670 77110005',
                'password' => Hash::make('password'),
                'branch_id' => null,
                'role' => 'auditor',
            ],
            [
                'name' => 'Abilio Guterres (Membru Ezemplu)',
                'email' => 'member1@koperativa.tl',
                'phone' => '+670 77110006',
                'password' => Hash::make('password'),
                'branch_id' => 1,
                'role' => 'member',
            ],
        ];

        foreach ($users as $u) {
            $user = User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'phone' => $u['phone'],
                    'password' => $u['password'],
                    'branch_id' => $u['branch_id'],
                    'is_active' => true,
                ]
            );
            $user->syncRoles([$u['role']]);
        }
    }
}
