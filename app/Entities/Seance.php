<?php

declare(strict_types=1);

namespace FitConnect\Entities;

/**
 * Entité Seance - Représente une séance d'entraînement d'un adhérent.
 * Reflète fidèlement la table `seance` du MLD :
 *   id_seance (VARCHAR PK), type_activite, duree (TIME → string HH:MM:SS),
 *   equipement (nullable), id_salle (FK), id_adherent (FK), date_seance.
 * Règle : une séance ne peut être enregistrée que si l'abonnement est valide à la date du jour.
 */
class Seance
{
    private string    $idSeance;
    private string    $typeActivite;
    private string    $duree;           // Format TIME MySQL : "HH:MM:SS"
    private ?string   $equipement;      // Optionnel selon la DB
    private string    $idSalle;
    private string    $idAdherent;

    public function __construct(
        string    $idSeance,
        string    $typeActivite,
        string    $duree,
        ?string   $equipement,
        string    $idSalle,
        string    $idAdherent
    ) {
        $this->idSeance     = $idSeance;
        $this->typeActivite = $typeActivite;
        $this->duree        = $duree;
        $this->equipement   = $equipement ?: null;
        $this->idSalle      = $idSalle;
        $this->idAdherent   = $idAdherent;
    }

    // --- Getters ---

    public function getIdSeance(): string
    {
        return $this->idSeance;
    }

    public function getTypeActivite(): string
    {
        return $this->typeActivite;
    }

    public function getDuree(): string
    {
        return $this->duree;
    }

    public function getEquipement(): ?string
    {
        return $this->equipement;
    }

    public function getIdSalle(): string
    {
        return $this->idSalle;
    }

    public function getIdAdherent(): string
    {
        return $this->idAdherent;
    }

    // --- Setters ---

    public function setTypeActivite(string $typeActivite): void
    {
        $this->typeActivite = $typeActivite;
    }

    public function setDuree(string $duree): void
    {
        $this->duree = $duree;
    }

    public function setEquipement(?string $equipement): void
    {
        $this->equipement = $equipement ?: null;
    }

    public function setIdSalle(string $idSalle): void
    {
        $this->idSalle = $idSalle;
    }

    public function setIdAdherent(string $idAdherent): void
    {
        $this->idAdherent = $idAdherent;
    }

    // --- Méthodes métier ---

    /**
     * Retourne la durée formatée de façon lisible (ex: "1h00", "45min").
     * Convertit le format TIME MySQL "HH:MM:SS" en chaîne lisible.
     */
    public function getDureeFormatee(): string
    {
        $parts   = explode(':', $this->duree);
        $heures  = (int) ($parts[0] ?? 0);
        $minutes = (int) ($parts[1] ?? 0);

        if ($heures > 0 && $minutes > 0) {
            return sprintf('%dh%02d', $heures, $minutes);
        }
        if ($heures > 0) {
            return "{$heures}h";
        }
        return "{$minutes}min";
    }

    /**
     * Retourne la durée totale en minutes (utile pour les statistiques).
     */
    public function getDureeMinutes(): int
    {
        $parts   = explode(':', $this->duree);
        $heures  = (int) ($parts[0] ?? 0);
        $minutes = (int) ($parts[1] ?? 0);
        return $heures * 60 + $minutes;
    }

    public function toArray(): array
    {
        return [
            'id_seance'     => $this->idSeance,
            'type_activite' => $this->typeActivite,
            'duree'         => $this->duree,
            'duree_formatee'=> $this->getDureeFormatee(),
            'equipement'    => $this->equipement,
            'id_salle'      => $this->idSalle,
            'id_adherent'   => $this->idAdherent,
        ];
    }
}