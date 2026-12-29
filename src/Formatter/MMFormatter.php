<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;

/**
 * Validates and formats postcodes in Myanmar.
 *
 * Postcodes consist of 5 digits before September 2021 and 7 digits thereafter, without a separator.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mmrEn.pdf
 */
final class MMFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match('/^(?:[0-9]{5}|[0-9]{7})$/', $postcode) !== 1) {
            return null;
        }

        return $postcode;
    }
}
