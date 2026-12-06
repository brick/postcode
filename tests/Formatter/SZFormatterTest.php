<?php

declare(strict_types=1);

namespace Brick\Postcode\Tests\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Brick\Postcode\Formatter\SZFormatter;
use Brick\Postcode\Tests\CountryPostcodeFormatterTest;

/**
 * Unit tests for the SZ postcode formatter.
 */
class SZFormatterTest extends CountryPostcodeFormatterTest
{
    public static function providerFormat(): array
    {
        return [
            ['', null],

            ['1', null],
            ['12', null],
            ['123', null],
            ['1234', null],
            ['12345', null],

            ['A', null],
            ['AB', null],
            ['ABC', null],
            ['ABCD', null],
            ['ABCDE', null],

            ['A12', null],
            ['A123', null],
            ['B234', null],
            ['H100', 'H100'],
            ['L123', 'L123'],
            ['M123', 'M123'],
            ['S123', 'S123'],
            ['AB123', null],
            ['A1234', null],
        ];
    }

    protected function getFormatter(): CountryPostcodeFormatter
    {
        return new SZFormatter();
    }
}
