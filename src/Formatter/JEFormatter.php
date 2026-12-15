<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;

/**
 * Validates and formats the postcodes in Jersey.
 *
 * Postcode format is JE9 9AA, A standing for a capital letter and 9 for a digit.
 * The district is JE1 to JE5, and the last two letters never include C, I, K, M, O or V.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://en.wikipedia.org/wiki/JE_postcode_area
 */
final class JEFormatter implements CountryPostcodeFormatter
{
    /**
     * The regular expression pattern used to validate the postcode and extract the two parts.
     */
    private const PATTERN
        = '/^'
        . '(JE[1-5])'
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
