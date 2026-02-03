<?php

/**
 * Item Data DTO
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\DTO;

use Illuminate\Contracts\Support\Arrayable;

class ItemData implements Arrayable
{
    public function __construct(
        public readonly string $name,
        public readonly string $unit,
        public readonly float $quantity,
        public readonly float $price,
        public readonly ?string $code = null,
        public readonly ?string $characteristics = null,
        public readonly ?float $weight = null,
        public readonly ?float $volume = null,
        public readonly ?int $places = null,
        public readonly ?float $returnedQuantity = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? '',
            unit: $data['unit'] ?? 'шт',
            quantity: (float) ($data['quantity'] ?? 0),
            price: (float) ($data['price'] ?? 0),
            code: $data['code'] ?? null,
            characteristics: $data['characteristics'] ?? null,
            weight: isset($data['weight']) ? (float) $data['weight'] : null,
            volume: isset($data['volume']) ? (float) $data['volume'] : null,
            places: isset($data['places']) ? (int) $data['places'] : null,
            returnedQuantity: isset($data['returned_quantity']) ? (float) $data['returned_quantity'] : null,
        );
    }

    public function amount(): float
    {
        return $this->quantity * $this->price;
    }

    public function totalWeight(): ?float
    {
        return $this->weight !== null ? $this->weight * $this->quantity : null;
    }

    public function returnedAmount(): float
    {
        $qty = $this->returnedQuantity ?? $this->quantity;
        return $qty * $this->price;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'unit' => $this->unit,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'code' => $this->code,
            'characteristics' => $this->characteristics,
            'weight' => $this->weight,
            'volume' => $this->volume,
            'places' => $this->places,
            'returned_quantity' => $this->returnedQuantity,
        ];
    }
}