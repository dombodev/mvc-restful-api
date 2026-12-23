<?php

declare(strict_types=1);

namespace Tests\Unit;

use Classes\Config;
use PHPUnit\Framework\TestCase;

class ConfigTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($_ENV['CONFIG_TEST']);
    }

    public function testSettingIsRead(): void
    {
        $_ENV['CONFIG_TEST'] = 'value';

        $this->assertSame('value', Config::get('CONFIG_TEST'));
    }

    public function testMissingSettingIsNamed(): void
    {
        $this->expectExceptionMessage('CONFIG_TEST is not set');

        Config::get('CONFIG_TEST');
    }
}
