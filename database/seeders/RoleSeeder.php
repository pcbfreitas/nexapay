<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrador',
                'slug' => 'admin',
                'description' => 'Administra a empresa e seus usuários.',
            ],
            [
                'name' => 'Operador Financeiro',
                'slug' => 'financial_operator',
                'description' => 'Gerencia fornecedores, pedidos e documentos financeiros.',
            ],
            [
                'name' => 'Aprovador Financeiro',
                'slug' => 'financial_approver',
                'description' => 'Analisa divergências e decide sobre aprovações financeiras.',
            ],
        ];

        foreach ($roles as $role) {
            $now = now();

            $existingRole = DB::table('roles')
                ->where('slug', $role['slug'])
                ->exists();

            if ($existingRole) {
                DB::table('roles')
                    ->where('slug', $role['slug'])
                    ->update([
                        'name' => $role['name'],
                        'description' => $role['description'],
                        'updated_at' => $now,
                    ]);

                continue;
            }

            DB::table('roles')->insert([
                'name' => $role['name'],
                'slug' => $role['slug'],
                'description' => $role['description'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}