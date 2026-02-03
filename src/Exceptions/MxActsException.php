<?php

/**
 * MX-Acts Exception
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Exceptions;

use Exception;

class MxActsException extends Exception
{
    public static function validationFailed(array $errors): self
    {
        return new self('Validation failed: ' . json_encode($errors, JSON_UNESCAPED_UNICODE));
    }

    public static function generationFailed(string $message): self
    {
        return new self("Generation failed: {$message}");
    }

    public static function saveFailed(string $path): self
    {
        return new self("Failed to save file: {$path}");
    }
}