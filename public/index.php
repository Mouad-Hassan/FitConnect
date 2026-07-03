<?php

declare(strict_types=1);

/**
 * FitConnect - Point d'entrée principal de l'application.
 * Routeur simple vers les controllers.
 * Autoloading PSR-4 personnalisé (config/autoload.php).
 */

require_once __DIR__ . '/../config/autoload.php';

use FitConnect\Config\App;
use FitConnect\Config\Database;
use FitConnect\Repositories\AdherentRepository;
use FitConnect\Repositories\AbonnementRepository;
use FitConnect\Repositories\SeanceRepository;
use FitConnect\Services\AdherentService;
use FitConnect\Services\AbonnementService;
use FitConnect\Services\SeanceService;
use FitConnect\Controllers\DashboardController;
use FitConnect\Controllers\AdherentController;
use FitConnect\Controllers\AbonnementController;
use FitConnect\Controllers\SeanceController;

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialiser le préfixe de base (détecté depuis SCRIPT_NAME automatiquement)
App::init();

// Gestion des erreurs en développement
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Vérifier la connexion à la base de données
try {
    Database::getConnection();
} catch (\RuntimeException $e) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Erreur DB</title>'
        . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">'
        . '</head><body><div class="container mt-5">'
        . '<div class="alert alert-danger"><h4>Erreur de connexion</h4>'
        . '<p>' . htmlspecialchars($e->getMessage()) . '</p>'
        . '<p>Vérifiez <code>config/Database.php</code> et importez <code>database/fitconnect.sql</code> dans phpMyAdmin.</p>'
        . '</div></div></body></html>';
    exit;
}

// --- Injection de dépendances ---
$adherentRepo   = new AdherentRepository();
$abonnementRepo = new AbonnementRepository();
$seanceRepo     = new SeanceRepository();

$adherentService   = new AdherentService($adherentRepo, $abonnementRepo);
$abonnementService = new AbonnementService($abonnementRepo, $adherentRepo);
$seanceService     = new SeanceService($seanceRepo, $adherentRepo, $abonnementRepo);

$dashboardController  = new DashboardController($adherentService, $abonnementService, $seanceService);
$adherentController   = new AdherentController($adherentService);
$abonnementController = new AbonnementController($abonnementService, $adherentService);
$seanceController     = new SeanceController($seanceService, $adherentService);

// --- Routing ---
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Retirer le préfixe du sous-dossier pour ne garder que le chemin applicatif
$base = App::base();
if ($base !== '' && str_starts_with($uri, $base)) {
    $uri = substr($uri, strlen($base));
}

// Retirer également le script index.php s'il est présent au début de l'URI
if (str_starts_with($uri, '/index.php')) {
    $uri = substr($uri, strlen('/index.php'));
}

// Supprimer le trailing slash sauf racine
$uri = rtrim($uri, '/');
if ($uri === '') {
    $uri = '/';
}

// --- Router ---
$matched = match (true) {
    // Dashboard
    $uri === '/' || $uri === '/dashboard'
        => $dashboardController->index(),

    // Adhérents
    $uri === '/adherents'
        => $adherentController->index(),
    $uri === '/adherents/create' && $method === 'GET'
        => $adherentController->create(),
    $uri === '/adherents/store' && $method === 'POST'
        => $adherentController->store(),

    // Adhérents (routes dynamiques avec ID varchar ex: A001)
    (bool) preg_match('#^/adherents/edit/([^/]+)$#', $uri, $m) && $method === 'GET'
        => $adherentController->edit($m[1]),
    (bool) preg_match('#^/adherents/update/([^/]+)$#', $uri, $m) && $method === 'POST'
        => $adherentController->update($m[1]),
    (bool) preg_match('#^/adherents/delete/([^/]+)$#', $uri, $m) && $method === 'POST'
        => $adherentController->delete($m[1]),

    // Abonnements
    $uri === '/abonnements'
        => $abonnementController->index(),
    $uri === '/abonnements/create' && $method === 'GET'
        => $abonnementController->create(),
    $uri === '/abonnements/store' && $method === 'POST'
        => $abonnementController->store(),
    (bool) preg_match('#^/abonnements/edit/([^/]+)$#', $uri, $m) && $method === 'GET'
        => $abonnementController->edit($m[1]),
    (bool) preg_match('#^/abonnements/update/([^/]+)$#', $uri, $m) && $method === 'POST'
        => $abonnementController->update($m[1]),
    (bool) preg_match('#^/abonnements/delete/([^/]+)$#', $uri, $m) && $method === 'POST'
        => $abonnementController->delete($m[1]),

    // Séances
    $uri === '/seances'
        => $seanceController->index(),
    $uri === '/seances/create' && $method === 'GET'
        => $seanceController->create(),
    $uri === '/seances/store' && $method === 'POST'
        => $seanceController->store(),
    (bool) preg_match('#^/seances/edit/([^/]+)$#', $uri, $m) && $method === 'GET'
        => $seanceController->edit($m[1]),
    (bool) preg_match('#^/seances/update/([^/]+)$#', $uri, $m) && $method === 'POST'
        => $seanceController->update($m[1]),
    (bool) preg_match('#^/seances/delete/([^/]+)$#', $uri, $m) && $method === 'POST'
        => $seanceController->delete($m[1]),

    // 404
    default => (static function () {
        http_response_code(404);
        echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>404</title>'
            . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">'
            . '</head><body><div class="container mt-5">'
            . '<div class="alert alert-warning"><h4>Page non trouvée (404)</h4>'
            . '<p>L\'URL demandée n\'existe pas.</p>'
            . '<a href="' . \FitConnect\Config\App::url('/') . '" class="btn btn-primary">Retour au tableau de bord</a>'
            . '</div></div></body></html>';
    })(),
};