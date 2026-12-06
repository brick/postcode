<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;
use function substr;

/**
 * Validates and formats postcodes in Peru.
 *
 * Postcodes consist of 5 digits, without separator.
 * The first two digits (ranging from 01–25) correspond to the department.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes_in_Peru
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/perEn.pdf
 */
final class PEFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match('/^[0-9]{5}$/', $postcode) !== 1) {
            return null;
        }

        $department = substr($postcode, 0, 2);

        if ($department < '01' || $department > '25') {
            return null;
        }

        return $postcode;
    }
}
