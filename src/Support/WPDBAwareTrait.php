<?php

namespace RestrictUserAccess\Support;

/**
 * Trait WPDBAwareTrait
 *
 * @author Joachim Jensen <joachim@dev.institute>
 * @license https://www.gnu.org/licenses/gpl-3.0.html
 */
trait WPDBAwareTrait
{
    public function wpdb(): \wpdb
    {
        global $wpdb;
        return $wpdb;
    }
}
