<?php

declare(strict_types=1);

namespace FitConnect\Repositories;

use FitConnect\Entities\Abonnement;

/**
 * Interface du repository Abonnement.
 */
interface AbonnementRepositoryInterface
{
    /** Retourne tous les abonnements. */
    public function findAll(): array;

    /** Retourne un abonnement par son identifiant (ex: 'AB001'). */
    public function findById(string $idAbonnement): ?Abonnement;

    /** Retourne l'abonnement d'un adhérent (unique, RG : 1 seul abonnement). */
    public function findByAdherentId(string $idAdherent): ?Abonnement;

    /** Retourne l'abonnement actif (valide à aujourd'hui) d'un adhérent. */
    public function findActiveByAdherentId(string $idAdherent): ?Abonnement;

    /** Persiste un nouvel abonnement. */
    public function create(Abonnement $abonnement): bool;

    /** Met à jour un abonnement existant. */
    public function update(Abonnement $abonnement): bool;

    /** Supprime un abonnement. */
    public function delete(string $idAbonnement): bool;

    /** Vérifie si l'adhérent possède déjà un abonnement. */
    public function hasAbonnement(string $idAdherent): bool;

    /** Retourne le nombre total d'abonnements. */
    public function count(): int;

    /** Génère le prochain identifiant (ex: 'AB006'). */
    public function generateNextId(): string;
}
