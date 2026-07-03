<?php

declare(strict_types=1);

namespace FitConnect\Controllers;

use FitConnect\Services\AdherentService;
use FitConnect\Services\AbonnementService;
use FitConnect\Services\SeanceService;

/**
 * Controller du tableau de bord.
 * Agrège les statistiques globales du réseau FitConnect.
 */
class DashboardController
{
    private AdherentService   $adherentService;
    private AbonnementService $abonnementService;
    private SeanceService     $seanceService;

    public function __construct(
        AdherentService   $adherentService,
        AbonnementService $abonnementService,
        SeanceService     $seanceService
    ) {
        $this->adherentService   = $adherentService;
        $this->abonnementService = $abonnementService;
        $this->seanceService     = $seanceService;
    }

    /**
     * Affiche le tableau de bord avec les statistiques du réseau.
     */
    public function index(): void
    {
        $stats = [
            'total_adherents'   => $this->adherentService->countAdherents(),
            'total_abonnements' => $this->abonnementService->countAbonnements(),
            'total_seances'     => $this->seanceService->countSeances(),
        ];

        // Top adhérents par nombre de séances
        $topAdherents  = $this->buildTopAdherents();
        // Séances récentes
        $recentSeances = $this->seanceService->getRecentSeances(5);

        $pageTitle = 'Tableau de bord — FitConnect';
        require __DIR__ . '/../../views/dashboard/index.php';
    }

    /**
     * Construit la liste des adhérents triés par nombre de séances (top 5).
     */
    private function buildTopAdherents(): array
    {
        $adherents = $this->adherentService->getAllAdherents();
        $top = [];

        foreach ($adherents as $adherent) {
            $seances = $this->seanceService->getSeancesByAdherent($adherent->getIdAdherent());
            if (count($seances) > 0) {
                $top[] = [
                    'nom'   => $adherent->getNomComplet(),
                    'count' => count($seances),
                ];
            }
        }

        usort($top, fn($a, $b) => $b['count'] <=> $a['count']);

        return array_slice($top, 0, 5);
    }
}
