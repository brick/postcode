<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function in_array;
use function str_starts_with;
use function substr;

/**
 * Validates and formats postcodes in Montserrat.
 *
 * The format is MSR followed by a space then 4 digits, one of the 8 postcodes of the territory.
 *
 * This formatter accepts the postcode both with and without the MSR prefix, and always outputs the prefix.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://en.wikipedia.org/wiki/Postal_codes_in_Montserrat
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/msrEn.pdf
 * @see https://www.gov.ms/wp-content/uploads/2014/02/Postal-Code-Guide-pamphlet.pdf
 */
final class MSFormatter implements CountryPostcodeFormatter
{
    private const POSTCODES = [
        '1110', '1120', '1210', '1230',
        '1250', '1310', '1330', '1350',
    ];

    #[Override]
    public function format(string $postcode): ?string
    {
        if (str_starts_with($postcode, 'MSR')) {
            $postcode = substr($postcode, 3);
        }

        if (! in_array($postcode, self::POSTCODES, true)) {
            return null;
        }

        return 'MSR ' . $postcode;
    }
}
