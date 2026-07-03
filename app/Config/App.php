<?php

declare(strict_types=1);

namespace FitConnect\Config;

/**
 * Classe utilitaire pour la gestion des URLs de l'application.
 * Détecte automatiquement le préfixe de base (sous-dossier XAMPP)
 * et génère des URLs absolues correctes.
 */
class App
{
    /** Préfixe de base détecté (ex: '/FIT-CONNECT/public' ou ''). */
    private static string $base = '';

    /**
     * Initialise le préfixe de base à partir de SCRIPT_NAME.
     * Doit être appelé une seule fois au démarrage (dans public/index.php).
     */
    public static function init(): void
    {
        // SCRIPT_NAME contient le chemin complet du script, ex: /FIT-CONNECT/public/index.php
        $script = $_SERVER['SCRIPT_NAME'] ?? '';

        // On retire /index.php pour obtenir le dossier de base
        if (str_ends_with($script, '/index.php')) {
            self::$base = substr($script, 0, -strlen('/index.php'));
        } else {
            self::$base = dirname($script);
        }

        // Normaliser : ne jamais terminer par '/'
        self::$base = rtrim(self::$base, '/');
    }

    /**
     * Retourne le préfixe de base (ex: '/FIT-CONNECT/public').
     */
    public static function base(): string
    {
        return self::$base;
    }

    /**
     * Génère une URL absolue en préfixant avec la base.
     * Exemple : App::url('/adherents') → '/FIT-CONNECT/public/adherents'
     */
    public static function url(string $path = '/'): string
    {
        // S'assurer que $path commence par '/'
        if (!str_starts_with($path, '/')) {
            $path = '/' . $path;
        }

        return self::$base . $path;
    }
}
