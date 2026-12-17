<?php

namespace App\DTOs;

final readonly class AtkData
{
    public function __construct(
        public string $name,
        public int $stock,
        public string $unit,
        public ?int $minStock = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) $data['name'],
            stock: (int) $data['stock'],
            unit: (string) $data['unit'],
            minStock: array_key_exists('min_stock', $data) && $data['min_stock'] !== null ? (int) $data['min_stock'] : null,
        );
    }

    public function toArray(): array
    {
        $payload = [
            'name' => $this->name,
            'stock' => $this->stock,
            'unit' => $this->unit,
        ];

        if ($this->minStock !== null) {
            $payload['min_stock'] = $this->minStock;
        }

        return $payload;
    }
}
