<?php

declare(strict_types=1);

namespace Brick\Postcode\Tests\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Brick\Postcode\Formatter\HRFormatter;
use Brick\Postcode\Tests\CountryPostcodeFormatterTest;

/**
 * Unit tests for the HR postcode formatter.
 */
class HRFormatterTest extends CountryPostcodeFormatterTest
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

            ['AB12345', null],
            ['HR10000', 'HR-10000'],
            ['HR21001', 'HR-21001'],
            ['HX12345', null],
            ['XR12345', null],
            ['XHR12345', null],
            ['HRX12345', null],
            ['HR1234', null],
            ['HR123456', null],
            ['HRHR12345', null],

            ['A', null],
            ['AB', null],
            ['ABC', null],
            ['ABCD', null],
            ['ABCDE', null],
            ['ABCDEF', null],
        ];
    }

    protected function getFormatter(): CountryPostcodeFormatter
    {
        return new HRFormatter();
    }
}
