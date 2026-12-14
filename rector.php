<?php

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPhpSets(
        php82: true,
    )
    ->withPreparedSets(
        deadCode: true,
        codingStyle: true,
        typeDeclarations: true,
        privatization: true,
    )
    ->withPaths([
        __DIR__ . '/src',
    ]);