<?php

/**
 * MX-3 Excel Export
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Exports;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use BAmbitions\MxActs\DTO\ActData;
use BAmbitions\MxActs\Enums\ActType;

class MX3Export implements FromView, WithTitle, ShouldAutoSize
{
    public function __construct(
        protected ActData $data
    ) {}

    public function view(): View
    {
        return view('mx-acts::excel.mx3', [
            'data' => $this->data,
            'type' => ActType::MX3,
        ]);
    }

    public function title(): string
    {
        return 'Акт МХ-3';
    }
}