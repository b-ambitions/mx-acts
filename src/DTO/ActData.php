<?php

/**
 * Act Data DTO
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\DTO;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use BAmbitions\MxActs\Exceptions\MxActsException;

class ActData implements Arrayable
{
    /** @var Collection<int, ItemData> */
    public readonly Collection $items;

    /**
     * @param array<ItemData>|Collection<int, ItemData> $items
     */
    public function __construct(
        public readonly string $number,
        public readonly Carbon $date,
        public readonly OrganizationData $keeper,
        public readonly OrganizationData $depositor,
        array|Collection $items,
        public readonly ?Carbon $storagePeriodFrom = null,
        public readonly ?Carbon $storagePeriodTo = null,
        public readonly ?string $storageConditions = null,
        public readonly ?string $storagePlace = null,
        public readonly ?string $contractNumber = null,
        public readonly ?Carbon $contractDate = null,
        public readonly ?Carbon $returnDate = null,
        public readonly ?string $returnedBy = null,
        public readonly ?string $receivedBy = null,
        public readonly ?string $notes = null,
    ) {
        $this->items = $items instanceof Collection ? $items : collect($items);
    }

    public static function fromArray(array $data): self
    {
        $keeper = $data['keeper'] instanceof OrganizationData
            ? $data['keeper']
            : OrganizationData::fromArray($data['keeper'] ?? []);

        $depositor = $data['depositor'] instanceof OrganizationData
            ? $data['depositor']
            : OrganizationData::fromArray($data['depositor'] ?? []);

        $items = collect($data['items'] ?? [])->map(
            fn($item) => $item instanceof ItemData ? $item : ItemData::fromArray($item)
        );

        return new self(
            number: $data['number'] ?? '',
            date: Carbon::parse($data['date'] ?? now()),
            keeper: $keeper,
            depositor: $depositor,
            items: $items,
            storagePeriodFrom: isset($data['storage_period_from']) ? Carbon::parse($data['storage_period_from']) : null,
            storagePeriodTo: isset($data['storage_period_to']) ? Carbon::parse($data['storage_period_to']) : null,
            storageConditions: $data['storage_conditions'] ?? null,
            storagePlace: $data['storage_place'] ?? null,
            contractNumber: $data['contract_number'] ?? null,
            contractDate: isset($data['contract_date']) ? Carbon::parse($data['contract_date']) : null,
            returnDate: isset($data['return_date']) ? Carbon::parse($data['return_date']) : null,
            returnedBy: $data['returned_by'] ?? null,
            receivedBy: $data['received_by'] ?? null,
            notes: $data['notes'] ?? null,
        );
    }

    public function validate(bool $forReturn = false): void
    {
        $errors = [];

        if (empty($this->number)) {
            $errors['number'] = 'Номер акта обязателен';
        }

        if (empty($this->keeper->name) || empty($this->keeper->inn)) {
            $errors['keeper'] = 'Данные хранителя обязательны';
        }

        if (empty($this->depositor->name) || empty($this->depositor->inn)) {
            $errors['depositor'] = 'Данные поклажедателя обязательны';
        }

        if ($this->items->isEmpty()) {
            $errors['items'] = 'Необходимо указать хотя бы одну позицию';
        }

        if ($forReturn && $this->returnDate === null) {
            $errors['return_date'] = 'Дата возврата обязательна для МХ-3';
        }

        if (!empty($errors)) {
            throw MxActsException::validationFailed($errors);
        }
    }

    public function totalQuantity(): float
    {
        return $this->items->sum('quantity');
    }

    public function totalAmount(): float
    {
        return $this->items->sum(fn(ItemData $item) => $item->amount());
    }

    public function totalWeight(): ?float
    {
        $weights = $this->items
            ->map(fn(ItemData $item) => $item->totalWeight())
            ->filter();

        return $weights->isNotEmpty() ? $weights->sum() : null;
    }

    public function totalReturnedQuantity(): float
    {
        return $this->items->sum(fn(ItemData $item) => $item->returnedQuantity ?? $item->quantity);
    }

    public function totalReturnedAmount(): float
    {
        return $this->items->sum(fn(ItemData $item) => $item->returnedAmount());
    }

    public function storagePeriod(): string
    {
        $format = config('mx-acts.date_format', 'd.m.Y');

        if ($this->storagePeriodFrom && $this->storagePeriodTo) {
            return "с {$this->storagePeriodFrom->format($format)} по {$this->storagePeriodTo->format($format)}";
        }

        if ($this->storagePeriodFrom) {
            return "с {$this->storagePeriodFrom->format($format)}";
        }

        if ($this->storagePeriodTo) {
            return "по {$this->storagePeriodTo->format($format)}";
        }

        return '';
    }

    public function formattedDate(): string
    {
        return $this->date->format(config('mx-acts.date_format', 'd.m.Y'));
    }

    public function toArray(): array
    {
        return [
            'number' => $this->number,
            'date' => $this->date->toDateString(),
            'keeper' => $this->keeper->toArray(),
            'depositor' => $this->depositor->toArray(),
            'items' => $this->items->map(fn(ItemData $item) => $item->toArray())->all(),
            'storage_period_from' => $this->storagePeriodFrom?->toDateString(),
            'storage_period_to' => $this->storagePeriodTo?->toDateString(),
            'storage_conditions' => $this->storageConditions,
            'storage_place' => $this->storagePlace,
            'contract_number' => $this->contractNumber,
            'contract_date' => $this->contractDate?->toDateString(),
            'return_date' => $this->returnDate?->toDateString(),
            'returned_by' => $this->returnedBy,
            'received_by' => $this->receivedBy,
            'notes' => $this->notes,
        ];
    }
}