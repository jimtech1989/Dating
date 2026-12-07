<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = ['super-admin', 'admin', 'moderator', 'support', 'user'];

        foreach ($roles as $role) {
            Role::findOrCreate($role, 'web');
        }

        $permissions = [
            'users.view', 'users.edit', 'users.ban', 'users.delete', 'users.impersonate',
            'verification.review', 'verification.override',
            'reports.view', 'reports.resolve', 'reports.assign',
            'fraud.view', 'fraud.act',
            'payments.view', 'payments.refund', 'payments.reconcile',
            'packages.manage', 'coupons.manage',
            'sms.view', 'sms.send', 'email.view', 'email.send',
            'ai.view', 'ai.configure',
            'cms.manage', 'settings.manage', 'audit.view',
            'roles.manage', 'backups.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        Role::findByName('super-admin', 'web')->syncPermissions($permissions);
        Role::findByName('admin', 'web')->syncPermissions(array_diff($permissions, ['roles.manage']));
        Role::findByName('moderator', 'web')->syncPermissions([
            'users.view', 'verification.review', 'reports.view', 'reports.resolve',
            'reports.assign', 'fraud.view',
        ]);
        Role::findByName('support', 'web')->syncPermissions([
            'users.view', 'reports.view', 'payments.view',
        ]);
    }
}
