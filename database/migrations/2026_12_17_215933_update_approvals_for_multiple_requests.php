<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

return new class extends Migration
{
    public function up(): void
    {
        // A coluna pode já existir devido à tentativa anterior.
        if (! Schema::hasColumn('approvals', 'request_number')) {
            Schema::table('approvals', function (Blueprint $table) {
                $table->unsignedInteger('request_number')
                    ->default(1)
                    ->after('reconciliation_id');
            });
        }

        // Remove temporariamente a FK que depende do índice antigo.
        Schema::table('approvals', function (Blueprint $table) {
            $table->dropForeign(
                'approvals_company_id_reconciliation_id_foreign'
            );
        });

        // Substitui o índice antigo pelo novo.
        Schema::table('approvals', function (Blueprint $table) {
            $table->dropUnique(
                'approvals_company_reconciliation_unique'
            );

            $table->unique(
                ['company_id', 'reconciliation_id', 'request_number'],
                'approvals_company_reconciliation_request_unique'
            );
        });

        // Restaura a FK.
        Schema::table('approvals', function (Blueprint $table) {
            $table->foreign(
                ['company_id', 'reconciliation_id'],
                'approvals_company_id_reconciliation_id_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('reconciliations')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE approvals
            ADD CONSTRAINT approvals_request_number_check
            CHECK (request_number > 0)
        ");
    }

    public function down(): void
    {
        $hasMultipleRequests = DB::table('approvals')
            ->select('company_id', 'reconciliation_id')
            ->groupBy('company_id', 'reconciliation_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasMultipleRequests) {
            throw new RuntimeException(
                'Não é possível reverter: existem conciliações com múltiplas solicitações de aprovação.'
            );
        }

        DB::statement("
            ALTER TABLE approvals
            DROP CHECK approvals_request_number_check
        ");

        Schema::table('approvals', function (Blueprint $table) {
            $table->dropForeign(
                'approvals_company_id_reconciliation_id_foreign'
            );

            $table->dropUnique(
                'approvals_company_reconciliation_request_unique'
            );

            $table->dropColumn('request_number');

            $table->unique(
                ['company_id', 'reconciliation_id'],
                'approvals_company_reconciliation_unique'
            );

            $table->foreign(
                ['company_id', 'reconciliation_id'],
                'approvals_company_id_reconciliation_id_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('reconciliations')
                ->restrictOnDelete();
        });
    }
};