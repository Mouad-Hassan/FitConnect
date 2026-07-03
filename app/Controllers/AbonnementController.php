<?php

declare(strict_types=1);

namespace FitConnect\Controllers;

use FitConnect\Config\App;
use FitConnect\Entities\Abonnement;
use FitConnect\Services\AbonnementService;
use FitConnect\Services\AdherentService;

/**
 * Controller de gestion des abonnements.
 */
class AbonnementController
{
    private AbonnementService $abonnementService;
    private AdherentService   $adherentService;

    public function __construct(
        AbonnementService $abonnementService,
        AdherentService   $adherentService
    ) {
        $this->abonnementService = $abonnementService;
        $this->adherentService   = $adherentService;
    }

    /** Liste tous les abonnements. */
    public function index(): void
    {
        $abonnements = $this->abonnementService->getAllAbonnements();
        $adherents   = $this->adherentService->getAllAdherents();
        $adherentsMap = [];
        foreach ($adherents as $a) {
            $adherentsMap[$a->getIdAdherent()] = $a;
        }
        $pageTitle = 'Liste des abonnements';
        require __DIR__ . '/../../views/abonnements/index.php';
    }

    /** Formulaire de création. */
    public function create(): void
    {
        $adherents = $this->adherentService->getAllAdherents();
        $types     = Abonnement::TYPES_VALIDES;
        $pageTitle = 'Nouvel abonnement';
        $errors    = [];
        require __DIR__ . '/../../views/abonnements/create.php';
    }

    /** Traite la création d'un abonnement (POST). */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . App::url('/abonnements/create'));
            exit;
        }

        try {
            $abonnement = $this->abonnementService->createAbonnement($_POST);
            $_SESSION['flash_success'] = "L'abonnement {$abonnement->getTypeAbonnement()} a été créé.";
            header('Location: ' . App::url('/abonnements'));
            exit;
        } catch (\Exception $e) {
            $adherents = $this->adherentService->getAllAdherents();
            $types     = Abonnement::TYPES_VALIDES;
            $pageTitle = 'Nouvel abonnement';
            $errors    = [$e->getMessage()];
            require __DIR__ . '/../../views/abonnements/create.php';
        }
    }

    /** Formulaire d'édition. */
    public function edit(string $id): void
    {
        $abonnement = $this->abonnementService->getAbonnementById($id);
        if ($abonnement === null) {
            $_SESSION['flash_error'] = "Abonnement introuvable.";
            header('Location: ' . App::url('/abonnements'));
            exit;
        }

        $adherents = $this->adherentService->getAllAdherents();
        $types     = Abonnement::TYPES_VALIDES;
        $pageTitle = "Modifier l'abonnement {$id}";
        $errors    = [];
        require __DIR__ . '/../../views/abonnements/edit.php';
    }

    /** Traite la mise à jour d'un abonnement (POST). */
    public function update(string $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . App::url("/abonnements/edit/{$id}"));
            exit;
        }

        try {
            $abonnement = $this->abonnementService->updateAbonnement($id, $_POST);
            $_SESSION['flash_success'] = "L'abonnement a été mis à jour.";
            header('Location: ' . App::url('/abonnements'));
            exit;
        } catch (\Exception $e) {
            $abonnement = $this->abonnementService->getAbonnementById($id);
            $adherents  = $this->adherentService->getAllAdherents();
            $types      = Abonnement::TYPES_VALIDES;
            $pageTitle  = "Modifier l'abonnement {$id}";
            $errors     = [$e->getMessage()];
            require __DIR__ . '/../../views/abonnements/edit.php';
        }
    }

    /** Supprime un abonnement (POST). */
    public function delete(string $id): void
    {
        try {
            $this->abonnementService->deleteAbonnement($id);
            $_SESSION['flash_success'] = "L'abonnement a été supprimé.";
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        header('Location: ' . App::url('/abonnements'));
        exit;
    }
}