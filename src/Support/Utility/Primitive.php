<?php

namespace RestrictUserAccess\Support\Utility;

/**
 * Class Primitive
 *
 * @author Joachim Jensen <joachim@dev.institute>
 * @license https://www.gnu.org/licenses/gpl-3.0.html
 */
class Primitive
{
    public static function stringOrNull($value): ?string
    {
        if (is_string($value)) {
            return $value;
        }
        return null;
    }

    public static function arrayOrNull($value): ?array
    {
        if (is_array($value)) {
            return $value;
        }
        return null;
    }
}
