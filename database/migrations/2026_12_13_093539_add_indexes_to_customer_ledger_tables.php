<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private function addIndexIfNotExists(string $table, string $indexName, array $columns): void
    {
        $existing = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
        if (!empty($existing)) {
            return;
        }

        $colTypes = [];
        foreach (DB::select("SHOW COLUMNS FROM `{$table}`") as $col) {
            $colTypes[$col->Field] = strtolower($col->Type);
        }

        $parts = [];
        foreach ($columns as $col) {
            $type = $colTypes[$col] ?? '';
            if (str_contains($type, 'varchar') || str_contains($type, 'text') || str_contains($type, 'char')) {
                $parts[] = "`{$col}`(100)";
            } else {
                $parts[] = "`{$col}`";
            }
        }

        $colList = implode(', ', $parts);
        DB::statement("CREATE INDEX `{$indexName}` ON `{$table}` ({$colList})");
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        $existing = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
        if (!empty($existing)) {
            DB::statement("DROP INDEX `{$indexName}` ON `{$table}`");
        }
    }

    public function up(): void
    {
        $this->addIndexIfNotExists('customer_ledgers', 'idx_customer_ledgers_customer_id', ['customer_id']);
        $this->addIndexIfNotExists('local_sales', 'idx_local_sales_customer_date', ['customer_id', 'Date']);
        $this->addIndexIfNotExists('customer_recoveries', 'idx_customer_recoveries_ledger_date', ['customer_ledger_id', 'date']);
        $this->addIndexIfNotExists('sale_returns', 'idx_sale_returns_type_party_created', ['sale_type', 'party_id', 'created_at']);
    }

    public function down(): void
    {
        $this->dropIndexIfExists('customer_ledgers', 'idx_customer_ledgers_customer_id');
        $this->dropIndexIfExists('local_sales', 'idx_local_sales_customer_date');
        $this->dropIndexIfExists('customer_recoveries', 'idx_customer_recoveries_ledger_date');
        $this->dropIndexIfExists('sale_returns', 'idx_sale_returns_type_party_created');
    }
};
