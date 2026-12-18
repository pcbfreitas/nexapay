<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'Visualizar empresas',
                'slug' => 'companies.view',
                'description' => 'Permite visualizar os dados da empresa.',
            ],
            [
                'name' => 'Gerenciar empresas',
                'slug' => 'companies.manage',
                'description' => 'Permite gerenciar os dados da empresa.',
            ],
            [
                'name' => 'Visualizar usuários',
                'slug' => 'users.view',
                'description' => 'Permite visualizar usuários da empresa.',
            ],
            [
                'name' => 'Gerenciar usuários',
                'slug' => 'users.manage',
                'description' => 'Permite gerenciar usuários da empresa.',
            ],
            [
                'name' => 'Gerenciar vínculos',
                'slug' => 'memberships.manage',
                'description' => 'Permite gerenciar os vínculos dos usuários com a empresa.',
            ],
            [
                'name' => 'Visualizar fornecedores',
                'slug' => 'suppliers.view',
                'description' => 'Permite visualizar fornecedores.',
            ],
            [
                'name' => 'Criar fornecedores',
                'slug' => 'suppliers.create',
                'description' => 'Permite cadastrar fornecedores.',
            ],
            [
                'name' => 'Atualizar fornecedores',
                'slug' => 'suppliers.update',
                'description' => 'Permite atualizar fornecedores.',
            ],
            [
                'name' => 'Visualizar pedidos de compra',
                'slug' => 'purchase_orders.view',
                'description' => 'Permite visualizar pedidos de compra.',
            ],
            [
                'name' => 'Criar pedidos de compra',
                'slug' => 'purchase_orders.create',
                'description' => 'Permite cadastrar pedidos de compra.',
            ],
            [
                'name' => 'Atualizar pedidos de compra',
                'slug' => 'purchase_orders.update',
                'description' => 'Permite atualizar pedidos de compra.',
            ],
            [
                'name' => 'Visualizar documentos',
                'slug' => 'documents.view',
                'description' => 'Permite visualizar documentos.',
            ],
            [
                'name' => 'Enviar documentos',
                'slug' => 'documents.upload',
                'description' => 'Permite enviar documentos.',
            ],
            [
                'name' => 'Atualizar documentos',
                'slug' => 'documents.update',
                'description' => 'Permite corrigir dados de documentos.',
            ],
            [
                'name' => 'Visualizar conciliações',
                'slug' => 'reconciliation.view',
                'description' => 'Permite visualizar conciliações.',
            ],
            [
                'name' => 'Executar conciliações',
                'slug' => 'reconciliation.execute',
                'description' => 'Permite executar conciliações.',
            ],
            [
                'name' => 'Visualizar divergências',
                'slug' => 'discrepancies.view',
                'description' => 'Permite visualizar divergências identificadas.',
            ],
            [
                'name' => 'Resolver divergências',
                'slug' => 'discrepancies.resolve',
                'description' => 'Permite tratar divergências identificadas.',
            ],
            [
                'name' => 'Visualizar aprovações',
                'slug' => 'approvals.view',
                'description' => 'Permite visualizar solicitações de aprovação.',
            ],
            [
                'name' => 'Decidir aprovações',
                'slug' => 'approvals.decide',
                'description' => 'Permite aprovar, rejeitar ou devolver conciliações para correção.',
            ],
            [
                'name' => 'Visualizar registros de auditoria',
                'slug' => 'audit_logs.view',
                'description' => 'Permite consultar o histórico de auditoria.',
            ],
        ];

        foreach ($permissions as $permission) {
            $now = now();

            $existingPermission = DB::table('permissions')
                ->where('slug', $permission['slug'])
                ->exists();

            if ($existingPermission) {
                DB::table('permissions')
                    ->where('slug', $permission['slug'])
                    ->update([
                        'name' => $permission['name'],
                        'description' => $permission['description'],
                        'updated_at' => $now,
                    ]);

                continue;
            }

            DB::table('permissions')->insert([
                'name' => $permission['name'],
                'slug' => $permission['slug'],
                'description' => $permission['description'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}