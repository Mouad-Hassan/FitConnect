<?php

declare(strict_types=1);

namespace FitConnect\Repositories;

use FitConnect\Entities\Seance;

/**
 * Interface du repository Seance.
 */
interface SeanceRepositoryInterface
{
    /** Retourne toutes les séances. */
    public function findAll(): array;

    /** Retourne une séance par son identifiant (ex: 'SE001'). */
    public function findById(string $idSeance): ?Seance;

    /** Retourne les séances d'un adhérent. */
    public function findByAdherentId(string $idAdherent): array;

    /** Retourne les séances d'une salle. */
    public function findBySalleId(string $idSalle): array;

    /** Retourne les N séances les plus récentes. */
    public function findRecent(int $limit = 5): array;

    /** Persiste une nouvelle séance. */
    public function create(Seance $seance): bool;

    /** Met à jour une séance existante. */
    public function update(Seance $seance): bool;

    /** Supprime une séance. */
    public function delete(string $idSeance): bool;

    /** Retourne le nombre total de séances. */
    public function count(): int;

    /** Génère le prochain identifiant (ex: 'SE006'). */
    public function generateNextId(): string;
}
