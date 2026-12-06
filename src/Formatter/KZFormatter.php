<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;

/**
 * Validates and formats postcodes in Kazakhstan.
 *
 * Two systems coexist during a transition: the former 6-digit numeric postcodes, and the new
 * 7-character alphanumeric postcodes, a letter followed by 2 digits and 4 letters or digits.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/kazEn.pdf
 */
final class KZFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match('/^([0-9]{6}|[A-Z][0-9]{2}[A-Z0-9]{4})$/', $postcode) !== 1) {
            return null;
        }

        return $postcode;
    }
}
