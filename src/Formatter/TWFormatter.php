<?php

declare(strict_types=1);

namespace Brick\Postcode\Formatter;

use Brick\Postcode\CountryPostcodeFormatter;
use Override;

use function preg_match;

/**
 * Validates and formats postcodes in Taiwan.
 *
 * Postcodes consist of 3, 5 or 6 digits, without separator.
 *
 * The first three digits of the postal code are required; the last two or three digits are optional.
 * The 3+3 format was introduced in 2020.
 *
 * @see https://en.wikipedia.org/wiki/List_of_postal_codes
 * @see https://en.wikipedia.org/wiki/Postal_codes_in_Taiwan
 * @see https://www.post.gov.tw/post/internet/U_english2/default.jsp
 */
final class TWFormatter implements CountryPostcodeFormatter
{
    #[Override]
    public function format(string $postcode): ?string
    {
        if (preg_match('/^[0-9]{3}(?:[0-9]{2,3})?$/', $postcode) !== 1) {
            return null;
        }

        return $postcode;
    }
}
