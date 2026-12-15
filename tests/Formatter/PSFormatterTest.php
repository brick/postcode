<?php

declare(strict_types=1);

namespace Brick\Postcode\Tests\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Brick\Postcode\Formatter\PSFormatter;
use Brick\Postcode\Tests\CountryPostcodeFormatterTest;

/**
 * Unit tests for the PS postcode formatter.
 */
class PSFormatterTest extends CountryPostcodeFormatterTest
{
    public static function providerFormat(): array
    {
        return [
            ['', null],

            ['1', null],
            ['12', null],
            ['123', 'P123'],
            ['1234', null],
            ['123456', null],
            ['1234567', 'P1234567'],
            ['12345678', null],

            ['A', null],
            ['AB', null],
            ['ABC', null],
            ['ABCD', null],

            ['P12', null],
            ['P123', 'P123'],
            ['P1234', null],
            ['P6100154', 'P6100154'],
            ['P61001545', null],
            ['PP123', null],
            ['X1234567', null],
        ];
    }

    protected function getFormatter(): CountryPostcodeFormatter
    {
        return new PSFormatter();
    }
}
