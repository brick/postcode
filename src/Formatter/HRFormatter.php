<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;
use function str_starts_with;
use function substr;

/**
 * Validates and formats postcodes in Croatia.
 *
 * Postal codes in Croatia are 5 digit numeric.
 * Mail sent from other countries adds the ISO 3166-1 alpha-2 prefix, with that the format is HR-NNNNN.
 *
 * This formatter accepts inputs both with and without the HR prefix,
 * and outputs the prefix only if present in the input.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://en.wikipedia.org/wiki/Postal_codes_in_Croatia
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/hrvEn.pdf
 */
final class HRFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        $prefix = str_starts_with($postcode, 'HR');

        if ($prefix) {
            $postcode = substr($postcode, 2);
        }

        if (preg_match('/^[0-9]{5}$/', $postcode) !== 1) {
            return null;
        }

        if ($prefix) {
            return 'HR-' . $postcode;
        }

        return $postcode;
    }
}
