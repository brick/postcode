<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;

/**
 * Validates and formats the postcodes in Guernsey.
 *
 * Postcodes can have two different formats:
 *
 * - AAN NAA
 * - AANN NAA
 *
 * A stands for a capital letter, N stands for a digit.
 * The first two letters are always GY, and the district is GY1 to GY10.
 * The last two letters never include C, I, K, M, O or V.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://en.wikipedia.org/wiki/GY_postcode_area
 */
final class GGFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match('/^(GY(?:[1-9]|10))([0-9][ABD-HJLNP-UW-Z]{2})$/', $postcode, $matches) !== 1) {
            return null;
        }

        return $matches[1] . ' ' . $matches[2];
    }
}
