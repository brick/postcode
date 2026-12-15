<?php

declare(strict_types=1);

namespace Brick\Postcode\Tests\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Brick\Postcode\Formatter\NRFormatter;
use Brick\Postcode\Tests\CountryPostcodeFormatterTest;

/**
 * Unit tests for the NR postcode formatter.
 */
class NRFormatterTest extends CountryPostcodeFormatterTest
{
    public static function providerFormat(): array
    {
        return [
            ['', null],

            ['1', null],
            ['12', null],
            ['68', null],
            ['12345', null],

            ['A', null],
            ['AB', null],
            ['NRU', null],
            ['NRU6', null],
            ['NRU68', 'NRU68'],
            ['NRU69', null],
            ['NRU680', null],
            ['NR68', null],
            ['XNRU68', null],
        ];
    }

    protected function getFormatter(): CountryPostcodeFormatter
    {
        return new NRFormatter();
    }
}
