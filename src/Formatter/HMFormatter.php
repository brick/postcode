<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

/**
 * Validates and formats postcodes in Heard Island and McDonald Islands.
 *
 * This territory uses a single postcode, 7151.
 * Part of the Australian postal code system.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://www.upu.int/UPU/media/upu/documents/PostCode/General-Addressing-Issues.pdf
 */
final class HMFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if ($postcode === '7151') {
            return $postcode;
        }

        return null;
    }
}
