<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SchemaIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_foreign_key_columns_have_indexes_and_sessions_has_fk(): void
    {
        $expectedIndexes = [
            'activity_logs' => [['user_id']],
            'asset_loans' => [['asset_id'], ['user_id']],
            'assets' => [['category_id']],
            'atk_transactions' => [['atk_id']],
            'atk_requests' => [['user_id'], ['atk_id']],
            'sessions' => [['user_id']],
        ];

        foreach ($expectedIndexes as $table => $columnsList) {
            $indexed = array_map(
                fn (array $index) => $index['columns'],
                Schema::getIndexes($table)
            );
            foreach ($columnsList as $cols) {
                $this->assertContains($cols, $indexed, "Missing index on {$table}(".implode(',', $cols).')');
            }
        }

        $sessionFks = array_map(
            fn (array $fk) => $fk['columns'],
            Schema::getForeignKeys('sessions')
        );
        $this->assertContains(['user_id'], $sessionFks);
    }
}
