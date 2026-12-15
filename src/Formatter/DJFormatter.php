<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function in_array;

/**
 * Validates and formats postcodes in Djibouti.
 *
 * Postcodes consist of 5 digits, one per post office and its delivery zone:
 * 77101 to 77105 in Djibouti city, then 77201, 77301, 77401, 77501 and 77601.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/djiEn.pdf
 */
final class DJFormatter implements CountryPostcodeFormatter
{
    private const POSTCODES = [
        '77101', '77102', '77103', '77104', '77105',
        '77201', '77301', '77401', '77501', '77601',
    ];

    #[Override]
    public function format(string $postcode): ?string
    {
        if (! in_array($postcode, self::POSTCODES, true)) {
            return null;
        }

        return $postcode;
    }
}
