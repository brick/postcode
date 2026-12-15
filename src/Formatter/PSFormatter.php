<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;
use function str_starts_with;
use function substr;

/**
 * Validates and formats postcodes in Palestine.
 *
 * Postcode format is P followed by 7 digits: governorate, postal sector and zone (3 digits),
 * then the final point of delivery (4 digits), which can be left out.
 *
 * This formatter accepts the postcode both with and without the P prefix, and always outputs the prefix.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/pseEn.pdf
 * @see https://postcode.palestine.ps/
 */
final class PSFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (str_starts_with($postcode, 'P')) {
            $postcode = substr($postcode, 1);
        }

        if (preg_match('/^[0-9]{3}([0-9]{4})?$/', $postcode) !== 1) {
            return null;
        }

        return 'P' . $postcode;
    }
}
