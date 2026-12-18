<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $rolePermissions = [
            'admin' => [
                'companies.view',
                'companies.manage',
                'users.view',
                'users.manage',
                'memberships.manage',
                'suppliers.view',
                'purchase_orders.view',
                'documents.view',
                'reconciliation.view',
                'discrepancies.view',
                'approvals.view',
                'audit_logs.view',
            ],

            'financial_operator' => [
                'companies.view',
                'suppliers.view',
                'suppliers.create',
                'suppliers.update',
                'purchase_orders.view',
                'purchase_orders.create',
                'purchase_orders.update',
                'documents.view',
                'documents.upload',
                'documents.update',
                'reconciliation.view',
                'reconciliation.execute',
                'discrepancies.view',
                'discrepancies.resolve',
                'approvals.view',
            ],

            'financial_approver' => [
                'companies.view',
                'suppliers.view',
                'purchase_orders.view',
                'documents.view',
                'reconciliation.view',
                'discrepancies.view',
                'approvals.view',
                'approvals.decide',
            ],
        ];

        DB::transaction(function () use ($rolePermissions) {
            foreach ($rolePermissions as $roleSlug => $permissionSlugs) {
                $role = DB::table('roles')
                    ->where('slug', $roleSlug)
                    ->first();

                if (!$role) {
                    throw new RuntimeException(
                        "Perfil não encontrado: {$roleSlug}"
                    );
                }

                $permissions = DB::table('permissions')
                    ->whereIn('slug', $permissionSlugs)
                    ->pluck('id')
                    ->all();

                if (count($permissions) !== count($permissionSlugs)) {
                    throw new RuntimeException(
                        "Uma ou mais permissões não foram encontradas para {$roleSlug}."
                    );
                }

                DB::table('role_permissions')
                    ->where('role_id', $role->id)
                    ->delete();

                $records = array_map(
                    fn ($permissionId) => [
                        'role_id' => $role->id,
                        'permission_id' => $permissionId,
                    ],
                    $permissions
                );

                DB::table('role_permissions')->insert($records);
            }
        });
    }
}