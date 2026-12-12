<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;

/**
 * Validates and formats postcodes in Cambodia.
 *
 * Postcodes consist of 6 digits, without separator. The former 5-digit postcodes are still accepted.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/khmEn.pdf
 */
final class KHFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match('/^[0-9]{5,6}$/', $postcode) !== 1) {
            return null;
        }

        return $postcode;
    }
}
