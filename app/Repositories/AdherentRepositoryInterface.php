<?php

declare(strict_types=1);

namespace FitConnect\Repositories;

use FitConnect\Entities\Adherent;

/**
 * Interface du repository Adherent.
 * Définit le contrat d'accès aux données pour les adhérents.
 */
interface AdherentRepositoryInterface
{
    /** Retourne tous les adhérents triés par nom. */
    public function findAll(): array;

    /** Retourne un adhérent par son identifiant (ex: 'A001'). */
    public function findById(string $idAdherent): ?Adherent;

    /** Retourne un adhérent par son email. */
    public function findByEmail(string $email): ?Adherent;

    /** Persiste un nouvel adhérent en base. */
    public function create(Adherent $adherent): bool;

    /** Met à jour un adhérent existant. */
    public function update(Adherent $adherent): bool;

    /** Supprime un adhérent. Retourne false si impossible (contrainte FK). */
    public function delete(string $idAdherent): bool;

    /** Vérifie si l'adhérent possède des séances enregistrées. */
    public function hasSeances(string $idAdherent): bool;

    /** Retourne le nombre total d'adhérents. */
    public function count(): int;

    /** Génère le prochain identifiant (ex: 'A006'). */
    public function generateNextId(): string;
}
