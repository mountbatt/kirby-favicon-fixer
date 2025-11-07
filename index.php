<?php

use Kirby\Filesystem\F;

Kirby::plugin('mountbatt/favicon-fixer', [
    'hooks' => [
        'system.loadPlugins:after' => function () {

            $source = option('moritzebeling.kirby-favicon.favicon.ico');
            $target = kirby()->root('index') . '/favicon.ico';

            if (!$source || !F::exists($source)) {
                return; // keine Quelle vorhanden
            }

            $shouldCopy = false;

            if (!F::exists($target)) {
                // Ziel fehlt -> kopieren
                $shouldCopy = true;
            } else {
                // Hashes vergleichen
                $sourceHash = md5_file($source);
                $targetHash = md5_file($target);

                if ($sourceHash !== $targetHash) {
                    $shouldCopy = true;
                }
            }

            if ($shouldCopy) {
                try {
                    F::copy($source, $target, true); // true = überschreiben erlaubt
                } catch (Exception $e) {
                    // Favicon copy failed - do nothing at the moment
                }
            }
        }
    ]
]);
