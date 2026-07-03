<?php

declare(strict_types=1);

namespace FitConnect\Entities;

/**
 * Entité Abonnement - Représente l'abonnement d'un adhérent.
 * Reflète fidèlement la table `abonnement` du MLD :
 *   id_abonnement (VARCHAR PK), type_abonnement ENUM, date_debut, date_fin, id_adherent (FK).
 * Règle : un adhérent ne détient qu'un seul abonnement actif à la fois.
 */
class Abonnement
{
    public const TYPE_MENSUEL     = 'mensuel';
    public const TYPE_TRIMESTRIEL = 'trimestriel';
    public const TYPE_ANNUEL      = 'annuel';

    /** @var string[] Types valides issus du ENUM SQL */
    public const TYPES_VALIDES = [
        self::TYPE_MENSUEL,
        self::TYPE_TRIMESTRIEL,
        self::TYPE_ANNUEL,
    ];

    private string    $idAbonnement;
    private string    $typeAbonnement;
    private \DateTime $dateDebut;
    private \DateTime $dateFin;
    private string    $idAdherent;

    public function __construct(
        string    $idAbonnement,
        string    $typeAbonnement,
        \DateTime $dateDebut,
        \DateTime $dateFin,
        string    $idAdherent
    ) {
        $typeLower = strtolower($typeAbonnement);
        if (!in_array($typeLower, self::TYPES_VALIDES, true)) {
            throw new \InvalidArgumentException(
                "Type d'abonnement invalide : '{$typeAbonnement}'. Valeurs acceptées : "
                . implode(', ', self::TYPES_VALIDES)
            );
        }

        $this->idAbonnement   = $idAbonnement;
        $this->typeAbonnement = $typeLower;
        $this->dateDebut      = $dateDebut;
        $this->dateFin        = $dateFin;
        $this->idAdherent     = $idAdherent;
    }

    // --- Getters ---

    public function getIdAbonnement(): string
    {
        return $this->idAbonnement;
    }

    public function getTypeAbonnement(): string
    {
        return $this->typeAbonnement;
    }

    public function getDateDebut(): \DateTime
    {
        return $this->dateDebut;
    }

    public function getDateFin(): \DateTime
    {
        return $this->dateFin;
    }

    public function getIdAdherent(): string
    {
        return $this->idAdherent;
    }

    // --- Setters ---

    public function setTypeAbonnement(string $type): void
    {
        $typeLower = strtolower($type);
        if (!in_array($typeLower, self::TYPES_VALIDES, true)) {
            throw new \InvalidArgumentException("Type d'abonnement invalide : '{$type}'");
        }
        $this->typeAbonnement = $typeLower;
    }

    public function setDateDebut(\DateTime $dateDebut): void
    {
        $this->dateDebut = $dateDebut;
    }

    public function setDateFin(\DateTime $dateFin): void
    {
        $this->dateFin = $dateFin;
    }

    // --- Méthodes métier ---

    /**
     * Vérifie si l'abonnement est valide à une date donnée (par défaut : aujourd'hui).
     * Règle de gestion : date_debut <= $date <= date_fin.
     */
    public function estValide(?\DateTime $date = null): bool
    {
        $date = $date ?? new \DateTime();
        // Comparer uniquement les dates (sans heure)
        $dateStr  = $date->format('Y-m-d');
        $debutStr = $this->dateDebut->format('Y-m-d');
        $finStr   = $this->dateFin->format('Y-m-d');

        return $dateStr >= $debutStr && $dateStr <= $finStr;
    }

    /**
     * Retourne la durée de l'abonnement en jours.
     */
    public function getDureeJours(): int
    {
        return (int) $this->dateDebut->diff($this->dateFin)->days + 1;
    }

    public function toArray(): array
    {
        return [
            'id_abonnement'   => $this->idAbonnement,
            'type_abonnement' => $this->typeAbonnement,
            'date_debut'      => $this->dateDebut->format('Y-m-d'),
            'date_fin'        => $this->dateFin->format('Y-m-d'),
            'id_adherent'     => $this->idAdherent,
            'est_valide'      => $this->estValide(),
        ];
    }
}