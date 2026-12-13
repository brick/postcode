<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;

/**
 * Validates and formats postcodes in Mauritius.
 *
 * Postcodes consist of 5 digits, without separator.
 * Rodrigues Island uses R followed by 4 digits, Agaléga A followed by 4 digits.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://en.wikipedia.org/wiki/Postal_codes_in_Mauritius
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/musEn.pdf
 */
final class MUFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match('/^([0-9]{5}|[AR][0-9]{4})$/', $postcode) !== 1) {
            return null;
        }

        return $postcode;
    }
}
