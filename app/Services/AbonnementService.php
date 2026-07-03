<?php

declare(strict_types=1);

namespace FitConnect\Services;

use FitConnect\Entities\Abonnement;
use FitConnect\Repositories\AbonnementRepositoryInterface;
use FitConnect\Repositories\AdherentRepositoryInterface;

/**
 * Service de gestion des abonnements.
 * Applique les règles métier sur la validité et la création des abonnements.
 * RG : Un adhérent ne détient qu'un seul abonnement actif à la fois.
 * RG : La date de fin est calculée automatiquement depuis le type.
 */
class AbonnementService
{
    private AbonnementRepositoryInterface $abonnementRepo;
    private AdherentRepositoryInterface   $adherentRepo;

    public function __construct(
        AbonnementRepositoryInterface $abonnementRepo,
        AdherentRepositoryInterface   $adherentRepo
    ) {
        $this->abonnementRepo = $abonnementRepo;
        $this->adherentRepo   = $adherentRepo;
    }

    /** Retourne tous les abonnements. @return Abonnement[] */
    public function getAllAbonnements(): array
    {
        return $this->abonnementRepo->findAll();
    }

    /** Retourne un abonnement par son id (ex: 'AB001'). */
    public function getAbonnementById(string $id): ?Abonnement
    {
        return $this->abonnementRepo->findById($id);
    }

    /** Retourne l'abonnement actif d'un adhérent. */
    public function getActiveAbonnement(string $idAdherent): ?Abonnement
    {
        return $this->abonnementRepo->findActiveByAdherentId($idAdherent);
    }

    /** Retourne l'abonnement d'un adhérent (s'il existe). */
    public function getAbonnementByAdherent(string $idAdherent): ?Abonnement
    {
        return $this->abonnementRepo->findByAdherentId($idAdherent);
    }

    /**
     * Crée un nouvel abonnement après validation des règles métier.
     * Génère l'ID automatiquement et calcule la date de fin selon le type.
     */
    public function createAbonnement(array $data): Abonnement
    {
        $this->validateAbonnementData($data);

        $idAdherent = $data['id_adherent'];

        // Vérifier que l'adhérent existe
        if ($this->adherentRepo->findById($idAdherent) === null) {
            throw new \RuntimeException("L'adhérent sélectionné n'existe pas.");
        }

        // RG : un seul abonnement par adhérent (contrainte UNIQUE sur id_adherent en DB)
        if ($this->abonnementRepo->hasAbonnement($idAdherent)) {
            throw new \RuntimeException(
                "Cet adhérent possède déjà un abonnement. Supprimez-le avant d'en créer un nouveau."
            );
        }

        $type       = $data['type_abonnement'];
        $dateDebut  = new \DateTime($data['date_debut']);
        $dateFin    = $this->calculerDateFin($dateDebut, $type);
        $idAbonnement = $this->abonnementRepo->generateNextId();

        $abonnement = new Abonnement(
            idAbonnement:   $idAbonnement,
            typeAbonnement: $type,
            dateDebut:      $dateDebut,
            dateFin:        $dateFin,
            idAdherent:     $idAdherent
        );

        if (!$this->abonnementRepo->create($abonnement)) {
            throw new \RuntimeException("Erreur lors de la création de l'abonnement.");
        }

        return $abonnement;
    }

    /**
     * Met à jour un abonnement existant (type et date de début).
     */
    public function updateAbonnement(string $id, array $data): Abonnement
    {
        $abonnement = $this->abonnementRepo->findById($id);
        if ($abonnement === null) {
            throw new \RuntimeException("Abonnement introuvable.");
        }

        $this->validateAbonnementData($data);

        $type      = $data['type_abonnement'];
        $dateDebut = new \DateTime($data['date_debut']);
        $dateFin   = $this->calculerDateFin($dateDebut, $type);

        $abonnement->setTypeAbonnement($type);
        $abonnement->setDateDebut($dateDebut);
        $abonnement->setDateFin($dateFin);

        if (!$this->abonnementRepo->update($abonnement)) {
            throw new \RuntimeException("Erreur lors de la mise à jour de l'abonnement.");
        }

        return $abonnement;
    }

    /**
     * Supprime un abonnement.
     */
    public function deleteAbonnement(string $id): bool
    {
        if ($this->abonnementRepo->findById($id) === null) {
            throw new \RuntimeException("Abonnement introuvable.");
        }
        return $this->abonnementRepo->delete($id);
    }

    /**
     * Vérifie si un adhérent a un abonnement valide à une date donnée (défaut: aujourd'hui).
     */
    public function hasValidAbonnement(string $idAdherent, ?\DateTime $date = null): bool
    {
        $abonnement = $this->abonnementRepo->findActiveByAdherentId($idAdherent);
        if ($abonnement === null) {
            return false;
        }
        return $abonnement->estValide($date);
    }

    /** Nombre total d'abonnements. */
    public function countAbonnements(): int
    {
        return $this->abonnementRepo->count();
    }

    /**
     * Calcule la date de fin selon le type d'abonnement.
     */
    private function calculerDateFin(\DateTime $dateDebut, string $type): \DateTime
    {
        $dateFin = clone $dateDebut;
        match ($type) {
            Abonnement::TYPE_MENSUEL     => $dateFin->modify('+1 month')->modify('-1 day'),
            Abonnement::TYPE_TRIMESTRIEL => $dateFin->modify('+3 months')->modify('-1 day'),
            Abonnement::TYPE_ANNUEL      => $dateFin->modify('+1 year')->modify('-1 day'),
            default => throw new \InvalidArgumentException("Type d'abonnement invalide.")
        };
        return $dateFin;
    }

    /**
     * Valide les données d'un abonnement.
     */
    private function validateAbonnementData(array $data): void
    {
        $required = ['id_adherent', 'type_abonnement', 'date_debut'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Le champ '{$field}' est obligatoire.");
            }
        }

        if (!in_array($data['type_abonnement'], Abonnement::TYPES_VALIDES, true)) {
            throw new \InvalidArgumentException(
                "Type d'abonnement invalide. Valeurs acceptées : "
                . implode(', ', Abonnement::TYPES_VALIDES)
            );
        }

        if (\DateTime::createFromFormat('Y-m-d', $data['date_debut']) === false) {
            throw new \InvalidArgumentException(
                "La date de début est invalide (format attendu : YYYY-MM-DD)."
            );
        }
    }
}