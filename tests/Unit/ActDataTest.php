<?php

/**
 * ActData Unit Tests
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Tests\Unit;

use Carbon\Carbon;
use BAmbitions\MxActs\DTO\ActData;
use BAmbitions\MxActs\DTO\ItemData;
use BAmbitions\MxActs\DTO\OrganizationData;
use BAmbitions\MxActs\Exceptions\MxActsException;
use BAmbitions\MxActs\Tests\TestCase;

class ActDataTest extends TestCase
{
    protected function createActData(array $overrides = []): ActData
    {
        $defaults = [
            'number' => 'TEST-001',
            'date' => Carbon::now(),
            'keeper' => new OrganizationData(
                name: 'ООО Хранитель',
                inn: '7701234567',
                kpp: '770101001'
            ),
            'depositor' => new OrganizationData(
                name: 'ООО Поклажедатель',
                inn: '7709876543',
                kpp: '770901001'
            ),
            'items' => [
                new ItemData(
                    name: 'Товар 1',
                    unit: 'шт',
                    quantity: 10,
                    price: 100.00
                ),
            ],
        ];

        return new ActData(...array_merge($defaults, $overrides));
    }

    public function test_can_create_act_data(): void
    {
        $data = $this->createActData();

        $this->assertEquals('TEST-001', $data->number);
        $this->assertInstanceOf(OrganizationData::class, $data->keeper);
        $this->assertInstanceOf(OrganizationData::class, $data->depositor);
        $this->assertCount(1, $data->items);
    }

    public function test_calculates_total_amount(): void
    {
        $data = $this->createActData([
            'items' => [
                new ItemData(name: 'Товар 1', unit: 'шт', quantity: 10, price: 100.00),
                new ItemData(name: 'Товар 2', unit: 'шт', quantity: 5, price: 200.00),
            ],
        ]);

        $this->assertEquals(2000.00, $data->totalAmount());
    }

    public function test_calculates_total_quantity(): void
    {
        $data = $this->createActData([
            'items' => [
                new ItemData(name: 'Товар 1', unit: 'шт', quantity: 10, price: 100.00),
                new ItemData(name: 'Товар 2', unit: 'шт', quantity: 5, price: 200.00),
            ],
        ]);

        $this->assertEquals(15, $data->totalQuantity());
    }

    public function test_validation_fails_without_number(): void
    {
        $this->expectException(MxActsException::class);

        $data = $this->createActData(['number' => '']);
        $data->validate();
    }

    public function test_validation_fails_without_items(): void
    {
        $this->expectException(MxActsException::class);

        $data = $this->createActData(['items' => []]);
        $data->validate();
    }

    public function test_validation_for_return_requires_return_date(): void
    {
        $this->expectException(MxActsException::class);

        $data = $this->createActData();
        $data->validate(forReturn: true);
    }

    public function test_can_create_from_array(): void
    {
        $data = ActData::fromArray([
            'number' => 'ARR-001',
            'date' => '2024-01-15',
            'keeper' => [
                'name' => 'Хранитель',
                'inn' => '1234567890',
            ],
            'depositor' => [
                'name' => 'Поклажедатель',
                'inn' => '0987654321',
            ],
            'items' => [
                ['name' => 'Товар', 'unit' => 'шт', 'quantity' => 1, 'price' => 100],
            ],
        ]);

        $this->assertEquals('ARR-001', $data->number);
        $this->assertEquals('Хранитель', $data->keeper->name);
    }

    public function test_formats_storage_period(): void
    {
        $data = $this->createActData([
            'storagePeriodFrom' => Carbon::parse('2024-01-01'),
            'storagePeriodTo' => Carbon::parse('2024-06-30'),
        ]);

        $this->assertEquals('с 01.01.2024 по 30.06.2024', $data->storagePeriod());
    }
}