<?php

declare(strict_types=1);

namespace FitConnect\Controllers;

use FitConnect\Config\App;
use FitConnect\Services\AdherentService;

/**
 * Controller de gestion des adhérents.
 * Orchestre le AdherentService pour les opérations CRUD.
 */
class AdherentController
{
    private AdherentService $adherentService;

    /** Salles disponibles dans le réseau FitConnect. */
    private const SALLES = [
        'S001' => 'FitConnect Centre',
        'S002' => 'FitConnect Agdal',
        'S003' => 'FitConnect Hay Riad',
        'S004' => 'FitConnect Temara',
    ];

    public function __construct(AdherentService $adherentService)
    {
        $this->adherentService = $adherentService;
    }

    /** Liste tous les adhérents. */
    public function index(): void
    {
        $adherents = $this->adherentService->getAllAdherents();
        $salles    = self::SALLES;
        $pageTitle = 'Liste des adhérents';
        require __DIR__ . '/../../views/adherents/index.php';
    }

    /** Affiche le formulaire de création. */
    public function create(): void
    {
        $salles    = self::SALLES;
        $pageTitle = 'Nouvel adhérent';
        $errors    = [];
        require __DIR__ . '/../../views/adherents/create.php';
    }

    /** Traite la création d'un adhérent (POST). */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . App::url('/adherents/create'));
            exit;
        }

        try {
            $adherent = $this->adherentService->createAdherent($_POST);
            $_SESSION['flash_success'] = "L'adhérent {$adherent->getNomComplet()} a été créé avec succès.";
            header('Location: ' . App::url('/adherents'));
            exit;
        } catch (\Exception $e) {
            $salles    = self::SALLES;
            $pageTitle = 'Nouvel adhérent';
            $errors    = [$e->getMessage()];
            require __DIR__ . '/../../views/adherents/create.php';
        }
    }

    /** Affiche le formulaire d'édition. */
    public function edit(string $id): void
    {
        $adherent = $this->adherentService->getAdherentById($id);
        if ($adherent === null) {
            $_SESSION['flash_error'] = "Adhérent introuvable.";
            header('Location: ' . App::url('/adherents'));
            exit;
        }

        $salles    = self::SALLES;
        $pageTitle = "Modifier {$adherent->getNomComplet()}";
        $errors    = [];
        require __DIR__ . '/../../views/adherents/edit.php';
    }

    /** Traite la mise à jour d'un adhérent (POST). */
    public function update(string $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . App::url("/adherents/edit/{$id}"));
            exit;
        }

        try {
            $adherent = $this->adherentService->updateAdherent($id, $_POST);
            $_SESSION['flash_success'] = "L'adhérent {$adherent->getNomComplet()} a été mis à jour.";
            header('Location: ' . App::url('/adherents'));
            exit;
        } catch (\Exception $e) {
            $adherent  = $this->adherentService->getAdherentById($id);
            $salles    = self::SALLES;
            $pageTitle = "Modifier " . ($adherent?->getNomComplet() ?? 'Adhérent');
            $errors    = [$e->getMessage()];
            require __DIR__ . '/../../views/adherents/edit.php';
        }
    }

    /** Supprime un adhérent (POST). */
    public function delete(string $id): void
    {
        try {
            $this->adherentService->deleteAdherent($id);
            $_SESSION['flash_success'] = "L'adhérent a été supprimé avec succès.";
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        header('Location: ' . App::url('/adherents'));
        exit;
    }
}