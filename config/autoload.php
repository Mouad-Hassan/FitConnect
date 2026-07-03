<?php

declare(strict_types=1);

/**
 * FitConnect - Autoloader PSR-4 personnalisé.
 * Évite l'utilisation de Composer et du dossier vendor.
 */
spl_autoload_register(static function (string $class): void {
    // Vérifie si la classe appartient à l'espace de noms FitConnect
    if (str_starts_with($class, 'FitConnect\\')) {
        $relativeClass = substr($class, strlen('FitConnect\\'));

        // Routage particulier pour la classe Database située directement dans le dossier /config
        if ($class === 'FitConnect\\Config\\Database') {
            $file = __DIR__ . '/Database.php';
        } else {
            // Remplace les séparateurs d'espace de noms par des séparateurs de dossier
            $file = __DIR__ . '/../app/' . str_replace('\\', '/', $relativeClass) . '.php';
        }

        if (file_exists($file)) {
            require_once $file;
        }
    }
});
