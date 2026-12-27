<?php

declare(strict_types=1);

namespace CodebarAg\CodingGuidelines\Tests;

use CodebarAg\CodingGuidelines\Tests\Support\Validation\SkillValidationAi;
use Laravel\Ai\AiServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            AiServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set(SkillValidationAi::config());
    }
}
