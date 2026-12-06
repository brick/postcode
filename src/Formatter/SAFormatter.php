<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;

/**
 * Validates and formats postcodes in Saudi Arabia.
 *
 * The postcode format is NNNNN, N standing for a digit, for both home delivery and PO Boxes.
 * The additional number of a home delivery address is written on the district line, not with the postcode.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/sauEn.pdf
 */
final class SAFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match('/^[0-9]{5}$/', $postcode) !== 1) {
            return null;
        }

        return $postcode;
    }
}
