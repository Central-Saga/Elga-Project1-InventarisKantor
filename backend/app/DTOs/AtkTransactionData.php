<?php

namespace App\DTOs;

final readonly class AtkTransactionData
{
    public function __construct(
        public int $atkId,
        public string $type,
        public int $qty,
        public ?string $recipientOrSupplier = null,
        public ?string $notes = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            atkId: (int) $data['atk_id'],
            type: (string) $data['type'],
            qty: (int) $data['qty'],
            recipientOrSupplier: isset($data['recipient_or_supplier']) ? (string) $data['recipient_or_supplier'] : null,
            notes: $data['notes'] ?? null,
        );
    }

    public function toArray(): array
    {
        $payload = [
            'atk_id' => $this->atkId,
            'qty' => $this->qty,
            'type' => $this->type,
        ];

        if ($this->recipientOrSupplier !== null) {
            $payload['recipient_or_supplier'] = $this->recipientOrSupplier;
        }
        if ($this->notes !== null) {
            $payload['notes'] = $this->notes;
        }

        return $payload;
    }
}
