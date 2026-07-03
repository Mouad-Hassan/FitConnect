<?php

declare(strict_types=1);

namespace FitConnect\Controllers;

use FitConnect\Config\App;
use FitConnect\Services\SeanceService;
use FitConnect\Services\AdherentService;

/**
 * Controller de gestion des séances.
 */
class SeanceController
{
    private SeanceService   $seanceService;
    private AdherentService $adherentService;

    /** Salles disponibles dans le réseau FitConnect. */
    private const SALLES = [
        'S001' => 'FitConnect Centre',
        'S002' => 'FitConnect Agdal',
        'S003' => 'FitConnect Hay Riad',
        'S004' => 'FitConnect Temara',
    ];

    public function __construct(
        SeanceService   $seanceService,
        AdherentService $adherentService
    ) {
        $this->seanceService   = $seanceService;
        $this->adherentService = $adherentService;
    }

    /** Liste toutes les séances. */
    public function index(): void
    {
        $seances   = $this->seanceService->getAllSeances();
        $adherents = $this->adherentService->getAllAdherents();
        $adherentsMap = [];
        foreach ($adherents as $a) {
            $adherentsMap[$a->getIdAdherent()] = $a;
        }
        $salles    = self::SALLES;
        $pageTitle = 'Liste des séances';
        require __DIR__ . '/../../views/seances/index.php';
    }

    /** Formulaire de création. */
    public function create(): void
    {
        $adherents = $this->adherentService->getAllAdherents();
        $salles    = self::SALLES;
        $pageTitle = 'Nouvelle séance';
        $errors    = [];
        require __DIR__ . '/../../views/seances/create.php';
    }

    /** Traite la création d'une séance (POST). */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . App::url('/seances/create'));
            exit;
        }

        try {
            $seance = $this->seanceService->createSeance($_POST);
            $_SESSION['flash_success'] = "La séance de {$seance->getTypeActivite()} a été enregistrée.";
            header('Location: ' . App::url('/seances'));
            exit;
        } catch (\Exception $e) {
            $adherents = $this->adherentService->getAllAdherents();
            $salles    = self::SALLES;
            $pageTitle = 'Nouvelle séance';
            $errors    = [$e->getMessage()];
            require __DIR__ . '/../../views/seances/create.php';
        }
    }

    /** Formulaire d'édition. */
    public function edit(string $id): void
    {
        $seance = $this->seanceService->getSeanceById($id);
        if ($seance === null) {
            $_SESSION['flash_error'] = "Séance introuvable.";
            header('Location: ' . App::url('/seances'));
            exit;
        }

        $adherents = $this->adherentService->getAllAdherents();
        $salles    = self::SALLES;
        $pageTitle = "Modifier la séance {$id}";
        $errors    = [];
        require __DIR__ . '/../../views/seances/edit.php';
    }

    /** Traite la mise à jour d'une séance (POST). */
    public function update(string $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . App::url("/seances/edit/{$id}"));
            exit;
        }

        try {
            $seance = $this->seanceService->updateSeance($id, $_POST);
            $_SESSION['flash_success'] = "La séance a été mise à jour.";
            header('Location: ' . App::url('/seances'));
            exit;
        } catch (\Exception $e) {
            $seance    = $this->seanceService->getSeanceById($id);
            $adherents = $this->adherentService->getAllAdherents();
            $salles    = self::SALLES;
            $pageTitle = "Modifier la séance {$id}";
            $errors    = [$e->getMessage()];
            require __DIR__ . '/../../views/seances/edit.php';
        }
    }

    /** Supprime une séance (POST). */
    public function delete(string $id): void
    {
        try {
            $this->seanceService->deleteSeance($id);
            $_SESSION['flash_success'] = "La séance a été supprimée.";
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        header('Location: ' . App::url('/seances'));
        exit;
    }
}