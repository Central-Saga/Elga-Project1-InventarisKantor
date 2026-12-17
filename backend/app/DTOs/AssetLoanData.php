<?php

namespace App\DTOs;

final readonly class AssetLoanData
{
    public function __construct(
        public int $assetId,
        public string $loanDate,
        public ?string $expectedReturnDate = null,
        public ?string $notes = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            assetId: (int) $data['asset_id'],
            loanDate: (string) $data['loan_date'],
            expectedReturnDate: isset($data['expected_return_date']) ? (string) $data['expected_return_date'] : null,
            notes: $data['notes'] ?? null,
        );
    }

    public function toArray(): array
    {
        $payload = [
            'asset_id' => $this->assetId,
            'loan_date' => $this->loanDate,
        ];

        if ($this->expectedReturnDate !== null) {
            $payload['expected_return_date'] = $this->expectedReturnDate;
        }
        if ($this->notes !== null) {
            $payload['notes'] = $this->notes;
        }

        return $payload;
    }
}
