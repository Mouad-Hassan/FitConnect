<?php

declare(strict_types=1);

namespace FitConnect\Services;

use FitConnect\Entities\Adherent;
use FitConnect\Repositories\AdherentRepositoryInterface;
use FitConnect\Repositories\AbonnementRepositoryInterface;

/**
 * Service de gestion des adhérents.
 * Applique les règles de gestion indépendamment de la couche de persistance.
 * RG : Un adhérent ne peut pas être supprimé s'il possède des séances ou un abonnement.
 */
class AdherentService
{
    private AdherentRepositoryInterface   $adherentRepo;
    private AbonnementRepositoryInterface $abonnementRepo;

    public function __construct(
        AdherentRepositoryInterface   $adherentRepo,
        AbonnementRepositoryInterface $abonnementRepo
    ) {
        $this->adherentRepo   = $adherentRepo;
        $this->abonnementRepo = $abonnementRepo;
    }

    /** Retourne tous les adhérents. @return Adherent[] */
    public function getAllAdherents(): array
    {
        return $this->adherentRepo->findAll();
    }

    /** Retourne un adhérent par son id (ex: 'A001'). */
    public function getAdherentById(string $id): ?Adherent
    {
        return $this->adherentRepo->findById($id);
    }

    /**
     * Crée un nouvel adhérent après validation des règles métier.
     * Génère automatiquement l'identifiant (A001, A002…).
     */
    public function createAdherent(array $data): Adherent
    {
        $this->validateAdherentData($data);

        // Unicité de l'email
        if ($this->adherentRepo->findByEmail($data['email']) !== null) {
            throw new \RuntimeException("Un adhérent avec cet email existe déjà.");
        }

        $idAdherent = $this->adherentRepo->generateNextId();

        $adherent = new Adherent(
            idAdherent: $idAdherent,
            nom:        trim($data['nom']),
            prenom:     trim($data['prenom']),
            email:      trim($data['email']),
            idSalle:    $data['id_salle']
        );

        if (!$this->adherentRepo->create($adherent)) {
            throw new \RuntimeException("Erreur lors de la création de l'adhérent.");
        }

        return $adherent;
    }

    /**
     * Met à jour un adhérent existant.
     */
    public function updateAdherent(string $id, array $data): Adherent
    {
        $adherent = $this->adherentRepo->findById($id);
        if ($adherent === null) {
            throw new \RuntimeException("Adhérent introuvable.");
        }

        $this->validateAdherentData($data);

        // Unicité de l'email si modifié
        if ($data['email'] !== $adherent->getEmail()) {
            $existing = $this->adherentRepo->findByEmail($data['email']);
            if ($existing !== null) {
                throw new \RuntimeException("Cet email est déjà utilisé par un autre adhérent.");
            }
        }

        $adherent->setNom(trim($data['nom']));
        $adherent->setPrenom(trim($data['prenom']));
        $adherent->setEmail(trim($data['email']));
        $adherent->setIdSalle($data['id_salle']);

        if (!$this->adherentRepo->update($adherent)) {
            throw new \RuntimeException("Erreur lors de la mise à jour de l'adhérent.");
        }

        return $adherent;
    }

    /**
     * Supprime un adhérent si les règles de gestion le permettent.
     * RG : impossible si l'adhérent possède des séances ou un abonnement en cours.
     */
    public function deleteAdherent(string $id): bool
    {
        $adherent = $this->adherentRepo->findById($id);
        if ($adherent === null) {
            throw new \RuntimeException("Adhérent introuvable.");
        }

        if ($this->abonnementRepo->hasAbonnement($id)) {
            throw new \RuntimeException(
                "Impossible de supprimer : l'adhérent possède un abonnement."
            );
        }

        if ($this->adherentRepo->hasSeances($id)) {
            throw new \RuntimeException(
                "Impossible de supprimer : l'adhérent possède des séances enregistrées."
            );
        }

        if (!$this->adherentRepo->delete($id)) {
            throw new \RuntimeException("Impossible de supprimer l'adhérent.");
        }

        return true;
    }

    /** Retourne le nombre total d'adhérents. */
    public function countAdherents(): int
    {
        return $this->adherentRepo->count();
    }

    /**
     * Valide les champs obligatoires et le format de l'email.
     */
    private function validateAdherentData(array $data): void
    {
        $required = ['nom', 'prenom', 'email', 'id_salle'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Le champ '{$field}' est obligatoire.");
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("L'adresse email n'est pas valide.");
        }

        $sallesValides = ['S001', 'S002', 'S003', 'S004'];
        if (!in_array($data['id_salle'], $sallesValides, true)) {
            throw new \InvalidArgumentException("La salle sélectionnée est invalide.");
        }
    }
}