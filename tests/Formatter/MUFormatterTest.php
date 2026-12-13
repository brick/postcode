<?php

declare(strict_types=1);

namespace Brick\Postcode\Tests\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Brick\Postcode\Formatter\MUFormatter;
use Brick\Postcode\Tests\CountryPostcodeFormatterTest;

/**
 * Unit tests for the MU postcode formatter.
 */
class MUFormatterTest extends CountryPostcodeFormatterTest
{
    public static function providerFormat(): array
    {
        return [
            ['', null],

            ['1', null],
            ['12', null],
            ['123', null],
            ['1234', null],
            ['12345', '12345'],
            ['123456', null],

            ['A', null],
            ['AB', null],
            ['ABC', null],
            ['ABCD', null],
            ['ABCDE', null],
            ['ABCDEF', null],

            ['R0000', 'R0000'],
            ['R5135', 'R5135'],
            ['A0000', 'A0000'],
            ['A1234', 'A1234'],
            ['B1234', null],
            ['A123', null],
            ['A12345', null],
            ['R123', null],
            ['R12345', null],
        ];
    }

    protected function getFormatter(): CountryPostcodeFormatter
    {
        return new MUFormatter();
    }
}
