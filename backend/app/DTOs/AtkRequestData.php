<?php

namespace App\DTOs;

final readonly class AtkRequestData
{
    public function __construct(
        public int $atkId,
        public int $quantity,
        public ?string $notes = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            atkId: (int) $data['atk_id'],
            quantity: (int) $data['quantity'],
            notes: $data['notes'] ?? null,
        );
    }

    public function toArray(): array
    {
        $payload = [
            'atk_id' => $this->atkId,
            'quantity' => $this->quantity,
        ];

        if ($this->notes !== null) {
            $payload['notes'] = $this->notes;
        }

        return $payload;
    }
}
