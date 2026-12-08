<?php

namespace Tests\Unit;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\Atk;
use App\Models\AtkRequest;
use App\Models\AtkTransaction;
use App\Models\Category;
use App\Models\User;
use PHPUnit\Framework\TestCase;

class ModelCastsTest extends TestCase
{
    public function test_all_eight_models_define_casts(): void
    {
        $models = [
            ActivityLog::class,
            Asset::class,
            AssetLoan::class,
            Atk::class,
            AtkRequest::class,
            AtkTransaction::class,
            Category::class,
            User::class,
        ];

        foreach ($models as $modelClass) {
            $reflection = new \ReflectionMethod($modelClass, 'casts');
            $this->assertSame(
                $modelClass,
                $reflection->getDeclaringClass()->getName(),
                "{$modelClass} must define its own casts() method"
            );
        }
    }

    public function test_atk_transaction_and_category_casts_are_configured(): void
    {
        $tx = new AtkTransaction(['atk_id' => '4', 'qty' => '12']);
        $this->assertSame(4, $tx->atk_id);
        $this->assertSame(12, $tx->qty);

        $category = new Category(['name' => 'Elektronik', 'type' => 'asset']);
        $this->assertSame('asset', $category->type);
    }
}
