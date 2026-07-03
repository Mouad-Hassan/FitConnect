<?php

declare(strict_types=1);

namespace FitConnect\Services;

use FitConnect\Entities\Seance;
use FitConnect\Repositories\SeanceRepositoryInterface;
use FitConnect\Repositories\AdherentRepositoryInterface;
use FitConnect\Repositories\AbonnementRepositoryInterface;

/**
 * Service de gestion des séances.
 * RG principale : une séance ne peut être enregistrée que si l'abonnement
 * de l'adhérent est valide à la date de la séance.
 */
class SeanceService
{
    private SeanceRepositoryInterface     $seanceRepo;
    private AdherentRepositoryInterface   $adherentRepo;
    private AbonnementRepositoryInterface $abonnementRepo;

    public function __construct(
        SeanceRepositoryInterface     $seanceRepo,
        AdherentRepositoryInterface   $adherentRepo,
        AbonnementRepositoryInterface $abonnementRepo
    ) {
        $this->seanceRepo     = $seanceRepo;
        $this->adherentRepo   = $adherentRepo;
        $this->abonnementRepo = $abonnementRepo;
    }

    /** Retourne toutes les séances. @return Seance[] */
    public function getAllSeances(): array
    {
        return $this->seanceRepo->findAll();
    }

    /** Retourne une séance par son id (ex: 'SE001'). */
    public function getSeanceById(string $id): ?Seance
    {
        return $this->seanceRepo->findById($id);
    }

    /** Retourne les séances d'un adhérent. @return Seance[] */
    public function getSeancesByAdherent(string $idAdherent): array
    {
        return $this->seanceRepo->findByAdherentId($idAdherent);
    }

    /** Retourne les séances d'une salle. @return Seance[] */
    public function getSeancesBySalle(string $idSalle): array
    {
        return $this->seanceRepo->findBySalleId($idSalle);
    }

    /** Retourne les N séances les plus récentes. @return Seance[] */
    public function getRecentSeances(int $limit = 5): array
    {
        return $this->seanceRepo->findRecent($limit);
    }

    /**
     * Crée une nouvelle séance après validation de l'abonnement.
     * RG : l'abonnement doit être valide à la date du jour (aujourd'hui).
     * La durée est transmise au format TIME MySQL "HH:MM" ou "HH:MM:SS".
     */
    public function createSeance(array $data): Seance
    {
        $this->validateSeanceData($data);

        $idAdherent  = $data['id_adherent'];
        $aujourdhui  = new \DateTime();

        // Vérifier que l'adhérent existe
        if ($this->adherentRepo->findById($idAdherent) === null) {
            throw new \RuntimeException("L'adhérent sélectionné n'existe pas.");
        }

        // RG : vérifier que l'abonnement est valide à la date du jour
        $abonnement = $this->abonnementRepo->findActiveByAdherentId($idAdherent);
        if ($abonnement === null || !$abonnement->estValide($aujourdhui)) {
            throw new \RuntimeException(
                "Impossible d'enregistrer la séance : l'adhérent ne possède pas d'abonnement "
                . "valide au " . $aujourdhui->format('d/m/Y') . "."
            );
        }

        $idSeance = $this->seanceRepo->generateNextId();

        // Normaliser la durée au format TIME MySQL "HH:MM:SS"
        $duree = $this->normaliseDuree($data['duree']);

        $seance = new Seance(
            idSeance:     $idSeance,
            typeActivite: trim($data['type_activite']),
            duree:        $duree,
            equipement:   !empty($data['equipement']) ? trim($data['equipement']) : null,
            idSalle:      $data['id_salle'],
            idAdherent:   $idAdherent
        );

        if (!$this->seanceRepo->create($seance)) {
            throw new \RuntimeException("Erreur lors de l'enregistrement de la séance.");
        }

        return $seance;
    }

    /**
     * Met à jour une séance existante.
     */
    public function updateSeance(string $id, array $data): Seance
    {
        $seance = $this->seanceRepo->findById($id);
        if ($seance === null) {
            throw new \RuntimeException("Séance introuvable.");
        }

        $this->validateSeanceData($data);

        $idAdherent = $data['id_adherent'];
        $aujourdhui = new \DateTime();

        // Vérifier l'abonnement valide à la date du jour
        $abonnement = $this->abonnementRepo->findActiveByAdherentId($idAdherent);
        if ($abonnement === null || !$abonnement->estValide($aujourdhui)) {
            throw new \RuntimeException(
                "Impossible de modifier : l'adhérent ne possède pas d'abonnement valide à la date du jour."
            );
        }

        $seance->setTypeActivite(trim($data['type_activite']));
        $seance->setDuree($this->normaliseDuree($data['duree']));
        $seance->setEquipement(!empty($data['equipement']) ? trim($data['equipement']) : null);
        $seance->setIdSalle($data['id_salle']);
        $seance->setIdAdherent($idAdherent);

        if (!$this->seanceRepo->update($seance)) {
            throw new \RuntimeException("Erreur lors de la mise à jour de la séance.");
        }

        return $seance;
    }

    /**
     * Supprime une séance.
     */
    public function deleteSeance(string $id): bool
    {
        if ($this->seanceRepo->findById($id) === null) {
            throw new \RuntimeException("Séance introuvable.");
        }
        return $this->seanceRepo->delete($id);
    }

    /** Nombre total de séances. */
    public function countSeances(): int
    {
        return $this->seanceRepo->count();
    }

    /**
     * Normalise la durée au format TIME MySQL "HH:MM:SS".
     * Accepte "HH:MM" et "HH:MM:SS".
     */
    private function normaliseDuree(string $duree): string
    {
        $parts = explode(':', $duree);
        $h = str_pad($parts[0] ?? '0', 2, '0', STR_PAD_LEFT);
        $m = str_pad($parts[1] ?? '0', 2, '0', STR_PAD_LEFT);
        $s = str_pad($parts[2] ?? '0', 2, '0', STR_PAD_LEFT);
        return "{$h}:{$m}:{$s}";
    }

    /**
     * Valide les données d'un séance.
     */
    private function validateSeanceData(array $data): void
    {
        $required = ['id_adherent', 'id_salle', 'type_activite', 'duree'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Le champ '{$field}' est obligatoire.");
            }
        }

        // Vérifier le format de la durée HH:MM ou HH:MM:SS
        if (!preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $data['duree'])) {
            throw new \InvalidArgumentException("La durée doit être au format HH:MM (ex: 01:30).");
        }
    }
}