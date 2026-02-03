<?php

/**
 * Act Type Enum
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Enums;

enum ActType: string
{
    case MX1 = 'mx1';
    case MX3 = 'mx3';

    public function label(): string
    {
        return match ($this) {
            self::MX1 => 'Акт о приеме-передаче ТМЦ на хранение',
            self::MX3 => 'Акт о возврате ТМЦ, сданных на хранение',
        };
    }

    public function okud(): string
    {
        return match ($this) {
            self::MX1 => '0335001',
            self::MX3 => '0335003',
        };
    }

    public function view(): string
    {
        return match ($this) {
            self::MX1 => 'mx-acts::mx1',
            self::MX3 => 'mx-acts::mx3',
        };
    }
}