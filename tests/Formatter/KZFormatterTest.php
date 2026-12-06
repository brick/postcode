<?php

declare(strict_types=1);

namespace Brick\Postcode\Tests\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Brick\Postcode\Formatter\KZFormatter;
use Brick\Postcode\Tests\CountryPostcodeFormatterTest;

/**
 * Unit tests for the KZ postcode formatter.
 */
class KZFormatterTest extends CountryPostcodeFormatterTest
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
            ['123456', '123456'],
            ['1234567', null],

            ['A', null],
            ['AB', null],
            ['ABC', null],
            ['ABCD', null],
            ['ABCDE', null],
            ['ABCDEF', null],
            ['ABCDEFG', null],

            ['Z00Y5M7', 'Z00Y5M7'],
            ['L16T0H2', 'L16T0H2'],
            ['M28X5F8', 'M28X5F8'],
            ['Z0Y5M7', null],
            ['Z00Y5M78', null],
            ['100Y5M7', null],
        ];
    }

    protected function getFormatter(): CountryPostcodeFormatter
    {
        return new KZFormatter();
    }
}
