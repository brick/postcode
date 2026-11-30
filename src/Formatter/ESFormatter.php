<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;
use function substr;

/**
 * Validates and formats postcodes in Spain.
 *
 * Postcodes consist of 5 digits, without separator.
 * The first two digits (ranging from 01–52) correspond to the province or autonomous city.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes_in_Spain
 * @see https://en.wikipedia.org/wiki/Postal_codes_in_Spain
 */
final class ESFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match('/^[0-9]{5}$/', $postcode) !== 1) {
            return null;
        }

        $province = substr($postcode, 0, 2);

        if ($province < '01' || $province > '52') {
            return null;
        }

        return $postcode;
    }
}
