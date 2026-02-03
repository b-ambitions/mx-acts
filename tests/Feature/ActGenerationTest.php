<?php

/**
 * Act Generation Feature Tests
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Tests\Feature;

use Carbon\Carbon;
use BAmbitions\MxActs\DTO\ActData;
use BAmbitions\MxActs\DTO\ItemData;
use BAmbitions\MxActs\DTO\OrganizationData;
use BAmbitions\MxActs\Facades\MxActs;
use BAmbitions\MxActs\Tests\TestCase;

class ActGenerationTest extends TestCase
{
    protected function createActData(): ActData
    {
        return new ActData(
            number: 'FEAT-001',
            date: Carbon::parse('2024-01-15'),
            keeper: new OrganizationData(
                name: 'ООО "Склад-Сервис"',
                inn: '7701234567',
                kpp: '770101001',
                address: 'г. Москва, ул. Складская, д. 1',
                okpo: '12345678'
            ),
            depositor: new OrganizationData(
                name: 'ООО "Торговый Дом"',
                inn: '7709876543',
                kpp: '770901001',
                address: 'г. Москва, ул. Торговая, д. 10'
            ),
            items: [
                new ItemData(
                    name: 'Телевизор Samsung 55"',
                    unit: 'шт',
                    quantity: 10,
                    price: 45000.00,
                    characteristics: 'LED, 4K UHD'
                ),
                new ItemData(
                    name: 'Холодильник LG',
                    unit: 'шт',
                    quantity: 5,
                    price: 65000.00,
                    characteristics: 'No Frost, 380л'
                ),
            ],
            storagePeriodFrom: Carbon::parse('2024-01-15'),
            storagePeriodTo: Carbon::parse('2024-06-15'),
            storageConditions: 'Сухое отапливаемое помещение',
            contractNumber: 'ДХ-2024/001',
            contractDate: Carbon::parse('2024-01-10'),
            returnDate: Carbon::parse('2024-06-15'),
        );
    }

    public function test_facade_generates_mx1_pdf(): void
    {
        $data = $this->createActData();
        $content = MxActs::mx1PdfContent($data);

        $this->assertNotEmpty($content);
        $this->assertStringStartsWith('%PDF', $content);
    }

    public function test_facade_generates_mx3_pdf(): void
    {
        $data = $this->createActData();
        $content = MxActs::mx3PdfContent($data);

        $this->assertNotEmpty($content);
        $this->assertStringStartsWith('%PDF', $content);
    }

    public function test_can_save_mx1_pdf_to_file(): void
    {
        $data = $this->createActData();
        $path = sys_get_temp_dir() . '/test_mx1.pdf';

        $result = MxActs::saveMx1Pdf($data, $path);

        $this->assertTrue($result);
        $this->assertFileExists($path);

        unlink($path);
    }

    public function test_can_save_mx3_pdf_to_file(): void
    {
        $data = $this->createActData();
        $path = sys_get_temp_dir() . '/test_mx3.pdf';

        $result = MxActs::saveMx3Pdf($data, $path);

        $this->assertTrue($result);
        $this->assertFileExists($path);

        unlink($path);
    }
}