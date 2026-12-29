<?php

namespace RestrictUserAccess\Support\Utility;

/**
 * Class Arr
 *
 * @author Joachim Jensen <joachim@dev.institute>
 * @license https://www.gnu.org/licenses/gpl-3.0.html
 */
class Arr
{
    /**
     * @phpstan-assert-if-true non-empty-array $value
     */
    public static function empty($value): bool
    {
        $value = Primitive::arrayOrNull($value);
        return $value === [] || $value === null;
    }
}
