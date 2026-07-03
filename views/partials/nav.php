<?php
use FitConnect\Config\App;

$currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = App::base();
// Retirer le préfixe de base pour la comparaison des liens actifs
if ($base !== '' && str_starts_with($currentUri, $base)) {
    $currentUri = substr($currentUri, strlen($base));
}
$currentUri = rtrim($currentUri, '/') ?: '/';

function navActive(string $prefix, string $current): string {
    if ($prefix === '/' && $current === '/') return 'active';
    if ($prefix !== '/' && str_starts_with($current, $prefix)) return 'active';
    return '';
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-0">
    <div class="container">
        <a class="navbar-brand" href="<?= App::url('/') ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#CB2957" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="d-inline-block align-middle me-2">
                <line x1="2" y1="12" x2="22" y2="12" />
                <rect x="5" y="5" width="2" height="14" rx="1" fill="#CB2957" />
                <rect x="7" y="7" width="1.5" height="10" rx="0.5" fill="#CB2957" />
                <rect x="17" y="5" width="2" height="14" rx="1" fill="#CB2957" />
                <rect x="15" y="7" width="1.5" height="10" rx="0.5" fill="#CB2957" />
            </svg>
            <span class="logo-text align-middle">FitConnect</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= navActive('/', $currentUri) ?>"
                       href="<?= App::url('/') ?>">
                        <i class="bi bi-speedometer2 me-1"></i>Tableau de bord
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= navActive('/adherents', $currentUri) ?>"
                       href="<?= App::url('/adherents') ?>">
                        <i class="bi bi-people me-1"></i>Adhérents
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= navActive('/abonnements', $currentUri) ?>"
                       href="<?= App::url('/abonnements') ?>">
                        <i class="bi bi-calendar-check me-1"></i>Abonnements
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= navActive('/seances', $currentUri) ?>"
                       href="<?= App::url('/seances') ?>">
                        <i class="bi bi-lightning me-1"></i>Séances
                    </a>
                </li>
            </ul>
            <span class="navbar-text text-muted small">
                <i class="bi bi-geo-alt me-1"></i>4 salles · Réseau FitConnect
            </span>
        </div>
    </div>
</nav>
