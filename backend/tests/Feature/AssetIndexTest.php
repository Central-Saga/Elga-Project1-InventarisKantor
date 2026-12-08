<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AssetIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_assets_table_has_indexes_for_status_category_and_serial_number(): void
    {
        $indexes = Schema::getIndexes('assets');
        $indexedColumns = array_map(fn (array $index) => $index['columns'], $indexes);

        $this->assertContains(['status'], $indexedColumns);
        $this->assertContains(['category_id'], $indexedColumns);
        $this->assertContains(['serial_number'], $indexedColumns);
        $this->assertContains(['category_id', 'status'], $indexedColumns);
    }
}
