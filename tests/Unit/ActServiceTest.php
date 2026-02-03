<?php

/**
 * ActService Unit Tests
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
use BAmbitions\MxActs\Services\ActService;
use BAmbitions\MxActs\Tests\TestCase;

class ActServiceTest extends TestCase
{
    protected ActService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ActService();
    }

    protected function createActData(): ActData
    {
        return new ActData(
            number: 'TEST-001',
            date: Carbon::now(),
            keeper: new OrganizationData(
                name: 'ООО Хранитель',
                inn: '7701234567',
                kpp: '770101001'
            ),
            depositor: new OrganizationData(
                name: 'ООО Поклажедатель',
                inn: '7709876543',
                kpp: '770901001'
            ),
            items: [
                new ItemData(
                    name: 'Товар 1',
                    unit: 'шт',
                    quantity: 10,
                    price: 100.00
                ),
            ],
            returnDate: Carbon::now(),
        );
    }

    public function test_service_can_be_instantiated(): void
    {
        $this->assertInstanceOf(ActService::class, $this->service);
    }

    public function test_can_generate_mx1_pdf_content(): void
    {
        $data = $this->createActData();
        $content = $this->service->mx1PdfContent($data);

        $this->assertNotEmpty($content);
        $this->assertStringStartsWith('%PDF', $content);
    }

    public function test_can_generate_mx3_pdf_content(): void
    {
        $data = $this->createActData();
        $content = $this->service->mx3PdfContent($data);

        $this->assertNotEmpty($content);
        $this->assertStringStartsWith('%PDF', $content);
    }
}