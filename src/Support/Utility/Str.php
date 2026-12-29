<?php

namespace RestrictUserAccess\Support\Utility;

/**
 * Class Str
 *
 * @author Joachim Jensen <joachim@dev.institute>
 * @license https://www.gnu.org/licenses/gpl-3.0.html
 */
class Str
{
    /**
     * @phpstan-assert-if-false non-empty-string $value
     */
    public static function empty($value): bool
    {
        return mb_strlen(Primitive::stringOrNull($value)) === 0;
    }
}
