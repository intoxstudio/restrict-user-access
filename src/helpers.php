<?php

use RestrictUserAccess\Application;

if (!function_exists('rua')) {
    function rua(): \RestrictUserAccess\Application
    {
        static $application;

        return $application ??= new Application();
    }
}
