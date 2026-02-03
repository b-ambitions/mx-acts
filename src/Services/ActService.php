<?php

/**
 * Act Service
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Services;

use Illuminate\Http\Response;
use BAmbitions\MxActs\DTO\ActData;
use BAmbitions\MxActs\Enums\ActType;
use BAmbitions\MxActs\Generators\ExcelGenerator;
use BAmbitions\MxActs\Generators\PdfGenerator;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ActService
{
    protected PdfGenerator $pdfGenerator;
    protected ExcelGenerator $excelGenerator;

    public function __construct(array $config = [])
    {
        $this->pdfGenerator = new PdfGenerator($config['pdf'] ?? []);
        $this->excelGenerator = new ExcelGenerator();
    }

    // MX-1 PDF Methods
    public function mx1Pdf(ActData $data): Response
    {
        return $this->pdfGenerator->generate($data, ActType::MX1);
    }

    public function mx1PdfStream(ActData $data): Response
    {
        return $this->pdfGenerator->stream($data, ActType::MX1);
    }

    public function mx1PdfContent(ActData $data): string
    {
        return $this->pdfGenerator->content($data, ActType::MX1);
    }

    public function saveMx1Pdf(ActData $data, string $path): bool
    {
        return $this->pdfGenerator->save($data, ActType::MX1, $path);
    }

    // MX-3 PDF Methods
    public function mx3Pdf(ActData $data): Response
    {
        return $this->pdfGenerator->generate($data, ActType::MX3);
    }

    public function mx3PdfStream(ActData $data): Response
    {
        return $this->pdfGenerator->stream($data, ActType::MX3);
    }

    public function mx3PdfContent(ActData $data): string
    {
        return $this->pdfGenerator->content($data, ActType::MX3);
    }

    public function saveMx3Pdf(ActData $data, string $path): bool
    {
        return $this->pdfGenerator->save($data, ActType::MX3, $path);
    }

    // MX-1 Excel Methods
    public function mx1Excel(ActData $data): BinaryFileResponse
    {
        return $this->excelGenerator->generate($data, ActType::MX1);
    }

    public function saveMx1Excel(ActData $data, string $path): bool
    {
        return $this->excelGenerator->save($data, ActType::MX1, $path);
    }

    // MX-3 Excel Methods
    public function mx3Excel(ActData $data): BinaryFileResponse
    {
        return $this->excelGenerator->generate($data, ActType::MX3);
    }

    public function saveMx3Excel(ActData $data, string $path): bool
    {
        return $this->excelGenerator->save($data, ActType::MX3, $path);
    }
}