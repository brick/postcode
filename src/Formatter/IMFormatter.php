<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;

/**
 * Validates and formats the postcodes in the Isle of Man.
 *
 * Postcodes can have two different formats:
 *
 * - IM9 9AA
 * - IM99 9AA
 *
 * A stands for a capital letter, 9 stands for a digit.
 * The district is IM1 to IM9, IM86, IM87 or IM99, and the last two letters never include C, I, K, M, O or V.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://en.wikipedia.org/wiki/IM_postcode_area
 */
final class IMFormatter implements CountryPostcodeFormatter
{
    /**
     * The regular expression pattern used to validate the postcode and extract the two parts.
     */
    private const PATTERN
        = '/^'
        . '(IM(?:[1-9]|86|87|99))'
        . '([0-9][ABD-HJLNP-UW-Z]{2})'
        . '$/';

    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match(self::PATTERN, $postcode, $matches) !== 1) {
            return null;
        }

        return $matches[1] . ' ' . $matches[2];
    }
}
