<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

/**
 * Validates and formats postcodes in Norfolk Island.
 *
 * This territory uses a single postcode, 2899.
 * Part of the Australian postal code system.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://en.wikipedia.org/wiki/Postcodes_in_Australia#External_territories
 */
final class NFFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if ($postcode === '2899') {
            return $postcode;
        }

        return null;
    }
}
