<?php

declare(strict_types=1);

namespace Brick\Postcode\Tests\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Brick\Postcode\Formatter\GGFormatter;
use Brick\Postcode\Tests\CountryPostcodeFormatterTest;

/**
 * Unit tests for the GG postcode formatter.
 */
class GGFormatterTest extends CountryPostcodeFormatterTest
{
    public static function providerFormat(): array
    {
        return [
            ['', null],

            ['AA999AA', null],
            ['XY999AA', null],
            ['GX999AA', null],
            ['GY999AA', null],
            ['GY123AB', null],
            ['GY11AA', 'GY1 1AA'],
            ['GY93AB', 'GY9 3AB'],
            ['GY101AB', 'GY10 1AB'],
            ['GY01AA', null],
            ['GY111AA', null],
            ['GY11CA', null],
            ['GY11AO', null],
            ['XGY123AB', null],
            ['GY123ABC', null],
            ['GY9999A', null],
            ['GY999A9', null],
        ];
    }

    protected function getFormatter(): CountryPostcodeFormatter
    {
        return new GGFormatter();
    }
}
