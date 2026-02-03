<?php

/**
 * Act Generator Interface
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Contracts;

use BAmbitions\MxActs\DTO\ActData;
use BAmbitions\MxActs\Enums\ActType;

interface ActGeneratorInterface
{
    public function generate(ActData $data, ActType $type): mixed;

    public function save(ActData $data, ActType $type, string $path): bool;
}