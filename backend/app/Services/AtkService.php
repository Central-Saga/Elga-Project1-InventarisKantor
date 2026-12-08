<?php

namespace App\Services;

use App\Models\Atk;
use App\Repositories\Contracts\AtkRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AtkService
{
    public function __construct(
        private readonly AtkRepositoryInterface $atks,
        private readonly AssetCodeGenerator $codes,
        private readonly ActivityLogService $activityLog,
    ) {}

    public function paginate(int $perPage): LengthAwarePaginator
    {
        return $this->atks->paginate($perPage);
    }

    public function find(int $id): Atk
    {
        return $this->atks->find($id);
    }

    public function create(array $attributes): Atk
    {
        $this->assertNonNegativeStock($attributes);
        $attributes['item_code'] = $this->codes->nextAtkCode();

        $atk = $this->atks->create($attributes);
        $this->activityLog->record('atk.created', Atk::class, $atk->id, $attributes);

        return $atk;
    }

    public function update(int $id, array $attributes): Atk
    {
        $this->assertNonNegativeStock($attributes);

        return DB::transaction(function () use ($id, $attributes): Atk {
            $atk = $this->atks->findForUpdate($id);
            $atk->fill($attributes);
            $this->atks->save($atk);
            $this->activityLog->record('atk.updated', Atk::class, $atk->id, [
                'before' => $atk->getOriginal(),
                'after' => $attributes,
            ]);

            return $atk;
        });
    }

    public function delete(int $id): void
    {
        $atk = $this->atks->find($id);
        $this->atks->delete($atk);
        $this->activityLog->record('atk.deleted', Atk::class, $atk->id, [
            'name' => $atk->name,
            'item_code' => $atk->item_code,
        ]);
    }

    private function assertNonNegativeStock(array $attributes): void
    {
        if (array_key_exists('stock', $attributes) && (int) $attributes['stock'] < 0) {
            throw ValidationException::withMessages([
                'stock' => ['Stok ATK tidak boleh bernilai negatif.'],
            ]);
        }

        if (array_key_exists('min_stock', $attributes) && $attributes['min_stock'] !== null && (int) $attributes['min_stock'] < 0) {
            throw ValidationException::withMessages([
                'min_stock' => ['Stok minimum ATK tidak boleh bernilai negatif.'],
            ]);
        }
    }
}
