<?php

/**
 * MX-Acts Facade
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Facades;

use Illuminate\Support\Facades\Facade;
use BAmbitions\MxActs\DTO\ActData;
use BAmbitions\MxActs\Services\ActService;

/**
 * @method static \Illuminate\Http\Response mx1Pdf(ActData $data)
 * @method static \Illuminate\Http\Response mx3Pdf(ActData $data)
 * @method static \Symfony\Component\HttpFoundation\BinaryFileResponse mx1Excel(ActData $data)
 * @method static \Symfony\Component\HttpFoundation\BinaryFileResponse mx3Excel(ActData $data)
 * @method static string mx1PdfContent(ActData $data)
 * @method static string mx3PdfContent(ActData $data)
 * @method static bool saveMx1Pdf(ActData $data, string $path)
 * @method static bool saveMx3Pdf(ActData $data, string $path)
 * @method static bool saveMx1Excel(ActData $data, string $path)
 * @method static bool saveMx3Excel(ActData $data, string $path)
 *
 * @see \MikhailSolovian\MxActs\Services\ActService
 */
class MxActs extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ActService::class;
    }
}