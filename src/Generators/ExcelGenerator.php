<?php

/**
 * Excel Generator
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Generators;

use Maatwebsite\Excel\Facades\Excel;
use BAmbitions\MxActs\Contracts\ActGeneratorInterface;
use BAmbitions\MxActs\DTO\ActData;
use BAmbitions\MxActs\Enums\ActType;
use BAmbitions\MxActs\Exports\MX1Export;
use BAmbitions\MxActs\Exports\MX3Export;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExcelGenerator implements ActGeneratorInterface
{
    public function generate(ActData $data, ActType $type): BinaryFileResponse
    {
        $type === ActType::MX1 ? $data->validate() : $data->validate(true);

        $export = $this->createExport($data, $type);

        return Excel::download($export, $this->filename($data, $type));
    }

    public function save(ActData $data, ActType $type, string $path): bool
    {
        $type === ActType::MX1 ? $data->validate() : $data->validate(true);

        $export = $this->createExport($data, $type);

        return Excel::store($export, $path);
    }

    protected function createExport(ActData $data, ActType $type): MX1Export|MX3Export
    {
        return match ($type) {
            ActType::MX1 => new MX1Export($data),
            ActType::MX3 => new MX3Export($data),
        };
    }

    protected function filename(ActData $data, ActType $type): string
    {
        return sprintf('%s_%s_%s.xlsx', $type->value, $data->number, $data->date->format('Y-m-d'));
    }
}