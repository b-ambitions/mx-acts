<?php

/**
 * PDF Generator
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Generators;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use BAmbitions\MxActs\Contracts\ActGeneratorInterface;
use BAmbitions\MxActs\DTO\ActData;
use BAmbitions\MxActs\Enums\ActType;
use BAmbitions\MxActs\Exceptions\MxActsException;

class PdfGenerator implements ActGeneratorInterface
{
    public function __construct(
        protected array $config = []
    ) {}

    public function generate(ActData $data, ActType $type): Response
    {
        $pdf = $this->createPdf($data, $type);

        return $pdf->download($this->filename($data, $type));
    }

    public function stream(ActData $data, ActType $type): Response
    {
        $pdf = $this->createPdf($data, $type);

        return $pdf->stream($this->filename($data, $type));
    }

    public function content(ActData $data, ActType $type): string
    {
        $pdf = $this->createPdf($data, $type);

        return $pdf->output();
    }

    public function save(ActData $data, ActType $type, string $path): bool
    {
        $pdf = $this->createPdf($data, $type);

        return $pdf->save($path) !== false;
    }

    protected function createPdf(ActData $data, ActType $type): \Barryvdh\DomPDF\PDF
    {
        $type === ActType::MX1 ? $data->validate() : $data->validate(true);

        return Pdf::loadView($type->view(), ['data' => $data, 'type' => $type])
            ->setPaper(
                $this->config['paper'] ?? 'a4',
                $this->config['orientation'] ?? 'portrait'
            );
    }

    protected function filename(ActData $data, ActType $type): string
    {
        return sprintf('%s_%s_%s.pdf', $type->value, $data->number, $data->date->format('Y-m-d'));
    }
}