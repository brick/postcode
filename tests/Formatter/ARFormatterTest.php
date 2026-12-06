<?php

declare(strict_types=1);

namespace Brick\Postcode\Tests\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Brick\Postcode\Formatter\ARFormatter;
use Brick\Postcode\Tests\CountryPostcodeFormatterTest;

/**
 * Unit tests for the AR postcode formatter.
 */
class ARFormatterTest extends CountryPostcodeFormatterTest
{
    public static function providerFormat(): array
    {
        return [
            ['', null],

            ['1', null],
            ['12', null],
            ['123', null],
            ['1234', '1234'],
            ['12345', null],
            ['123456', null],

            ['A', null],
            ['AB', null],
            ['ABC', null],
            ['ABCD', null],
            ['ABCDE', null],
            ['ABCDEF', null],

            ['A1234', null],
            ['A1234B', null],
            ['A1234BC', null],
            ['A1234BCD', 'A1234BCD'],
            ['C1070AAM', 'C1070AAM'],
            ['I1234BCD', null],
            ['O1234BCD', null],
            ['A1234BCDE', null],
            ['A12345BC', null],
            ['A12345BCD', null],
        ];
    }

    protected function getFormatter(): CountryPostcodeFormatter
    {
        return new ARFormatter();
    }
}
