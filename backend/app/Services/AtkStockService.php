<?php

namespace App\Services;

use App\DTOs\AtkTransactionData;
use App\Exceptions\InsufficientAtkStockException;
use App\Models\Atk;
use App\Models\AtkTransaction;
use App\Repositories\Contracts\AtkRepositoryInterface;
use App\Repositories\Contracts\AtkTransactionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AtkStockService
{
    public function __construct(
        private readonly AtkRepositoryInterface $atks,
        private readonly AtkTransactionRepositoryInterface $transactions,
    ) {}

    public function paginateTransactions(int $perPage): LengthAwarePaginator
    {
        return $this->transactions->paginateWithAtk($perPage);
    }

    public function addStock(int $atkId, int $amount): Atk
    {
        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'additional_stock' => ['Jumlah penambahan stok harus minimal 1.'],
            ]);
        }

        return DB::transaction(function () use ($atkId, $amount): Atk {
            $atk = $this->atks->findForUpdate($atkId);
            $this->atks->adjustStock($atk, $amount);

            return $this->atks->find($atkId);
        });
    }

    public function recordTransaction(AtkTransactionData $data): AtkTransaction
    {
        if ($data->qty <= 0) {
            throw ValidationException::withMessages([
                'qty' => ['Jumlah transaksi harus minimal 1.'],
            ]);
        }

        $attributes = $data->toArray();

        return DB::transaction(function () use ($attributes): AtkTransaction {
            $atk = $this->atks->findForUpdate($attributes['atk_id']);
            $quantity = $attributes['qty'];

            if ($attributes['type'] === 'out' && $atk->stock < $quantity) {
                throw new InsufficientAtkStockException($atk->stock);
            }

            $amount = $attributes['type'] === 'out' ? -$quantity : $quantity;
            $this->atks->adjustStock($atk, $amount);

            return $this->transactions->create($attributes);
        });
    }
}
