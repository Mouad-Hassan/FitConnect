<?php

declare(strict_types=1);

namespace FitConnect\Config;

use PDO;
use PDOException;

/**
 * Classe singleton de connexion à la base de données MySQL via PDO.
 * Centralise la connexion pour toute l'application.
 */
class Database
{
    private static ?PDO $instance = null;

    private const HOST = 'localhost';
    private const DB_NAME = 'fitconnect';
    private const USERNAME = 'root';
    private const PASSWORD = '';
    private const CHARSET = 'utf8mb4';

    /**
     * Retourne l'instance unique de connexion PDO.
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            try {
                $dsn = "mysql:host=" . self::HOST . ";dbname=" . self::DB_NAME . ";charset=" . self::CHARSET;
                self::$instance = new PDO($dsn, self::USERNAME, self::PASSWORD, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                error_log("[FitConnect] Erreur de connexion PDO : " . $e->getMessage());
                throw new \RuntimeException("Impossible de se connecter à la base de données FitConnect.");
            }
        }

        return self::$instance;
    }

    /**
     * Empêche le clonage (singleton).
     */
    private function __clone() {}

    /**
     * Empêche la désérialisation (singleton).
     */
    public function __wakeup()
    {
        throw new \RuntimeException("Unserialize non autorisé pour un singleton.");
    }
}