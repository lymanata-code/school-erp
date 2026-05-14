<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Permission catalog covering every foundation module.
        $modules = [
            'companies', 'branches', 'users', 'roles', 'permissions',
            'academic_years', 'terms', 'departments', 'shifts', 'rooms',
            'education_levels', 'classes', 'sections', 'subjects',
            'designations', 'staff', 'students', 'guardians',
        ];
        $actions = ['view', 'create', 'edit', 'delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(
                    ['module' => $module, 'action' => $action, 'guard_name' => 'web'],
                    ['name' => ucfirst($action).' '.str_replace('_', ' ', $module), 'description' => null]
                );
            }
        }

        // 2. Demo company + branches.
        $company = Company::firstOrCreate(
            ['code' => 'SCH001'],
            [
                'name' => 'Demo School Group',
                'legal_name' => 'Demo School Group Co., Ltd',
                'owner_name' => 'Admin Owner',
                'phone' => '+855 12 345 678',
                'email' => 'info@demo-school.test',
                'status' => 'active',
            ]
        );

        $branches = [
            ['code' => 'MAIN', 'name' => 'Main Campus'],
            ['code' => 'NORTH', 'name' => 'North Campus'],
        ];
        $branchModels = [];
        foreach ($branches as $b) {
            $branchModels[] = Branch::firstOrCreate(
                ['company_id' => $company->id, 'branch_code' => $b['code']],
                [
                    'name' => $b['name'],
                    'phone' => '+855 12 000 000',
                    'email' => strtolower($b['code']).'@demo-school.test',
                    'timezone' => 'Asia/Phnom_Penh',
                    'status' => 'active',
                ]
            );
        }

        // 3. Super-admin role + assign every permission.
        $superRole = Role::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'super-admin', 'guard_name' => 'web'],
            ['description' => 'Bypasses all gates via Gate::before in AppServiceProvider', 'status' => 'active']
        );
        $superRole->permissions()->sync(Permission::pluck('id'));

        // 4. Super-admin user assigned to all branches.
        $superUser = User::firstOrCreate(
            ['email' => 'admin@school-erp.test'],
            [
                'company_id' => $company->id,
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
                'is_super_admin' => true,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $superUser->roles()->syncWithoutDetaching([$superRole->id]);
        foreach ($branchModels as $b) {
            $superUser->branches()->syncWithoutDetaching([$b->id => ['is_default' => $b->branch_code === 'MAIN']]);
        }

        $this->command->info('Seeded:');
        $this->command->info("  Company: {$company->name} ({$company->code})");
        $this->command->info('  Branches: '.collect($branchModels)->pluck('name')->implode(', '));
        $this->command->info('  Permissions: '.Permission::count());
        $this->command->info('  Super-admin login: admin@school-erp.test / password');
    }
}
