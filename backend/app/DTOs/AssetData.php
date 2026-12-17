<?php

namespace App\DTOs;

final readonly class AssetData
{
    public function __construct(
        public string $name,
        public int $categoryId,
        public string $condition,
        public ?string $brand = null,
        public ?string $serialNumber = null,
        public ?string $status = null,
        public ?int $stock = null,
        public ?string $purchaseDate = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) $data['name'],
            categoryId: (int) $data['category_id'],
            condition: (string) $data['condition'],
            brand: $data['brand'] ?? null,
            serialNumber: $data['serial_number'] ?? null,
            status: $data['status'] ?? null,
            stock: array_key_exists('stock', $data) && $data['stock'] !== null ? (int) $data['stock'] : null,
            purchaseDate: $data['purchase_date'] ?? null,
        );
    }

    public function toArray(): array
    {
        $payload = [
            'name' => $this->name,
            'category_id' => $this->categoryId,
            'condition' => $this->condition,
            'brand' => $this->brand,
            'serial_number' => $this->serialNumber,
            'purchase_date' => $this->purchaseDate,
        ];

        if ($this->status !== null) {
            $payload['status'] = $this->status;
        }
        if ($this->stock !== null) {
            $payload['stock'] = $this->stock;
        }

        return $payload;
    }
}
