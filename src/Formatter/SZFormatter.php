<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;

/**
 * Validates and formats postcodes in Swaziland.
 *
 * Postcode format is ANNN, A standing for the region letter (H, L, M or S) and N for a digit.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/swzEn.pdf
 */
final class SZFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match('/^[HLMS][0-9]{3}$/', $postcode, $matches) !== 1) {
            return null;
        }

        return $postcode;
    }
}
