<?php

/**
 * Base Test Case
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\Tests;

use BAmbitions\MxActs\MxActsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            MxActsServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'MxActs' => \MikhailSolovian\MxActs\Facades\MxActs::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('mx-acts.date_format', 'd.m.Y');
    }
}