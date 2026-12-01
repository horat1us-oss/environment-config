<?php

namespace Horat1us\Environment\Tests\Unit\Exception;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Horat1us\Environment\Exception\Invalid;

/**
 * Class InvalidTest
 * @package Horat1us\Environment\Tests\Unit\Exception
 * @internal
 */
#[CoversClass(\Horat1us\Environment\Exception\Invalid::class)]
class InvalidTest extends TestCase
{
    protected const VALUE = 'value';
    protected const MESSAGE = 'message';

    /** @var Invalid */
    protected $fakeInvalid;

    protected function setUp(): void
    {
        $this->fakeInvalid = new Invalid(static::VALUE, static::MESSAGE);
    }

    public function testToString(): void
    {
        $expectedExceptionStringConversion = Invalid::class . ': '
            . $this->fakeInvalid->getMessage() . ' in '
            . $this->fakeInvalid->getFile() . ':'
            . $this->fakeInvalid->getLine() . PHP_EOL
            . 'Stack trace:' . PHP_EOL
            . $this->fakeInvalid->getTraceAsString() . PHP_EOL
            . "Value: '" . static::VALUE . "'";

        $this->assertEquals($expectedExceptionStringConversion, (string) $this->fakeInvalid);
    }
}
