<?php

declare(strict_types=1);

namespace FitConnect\Repositories;

use FitConnect\Config\Database;
use FitConnect\Entities\Seance;
use PDO;

/**
 * Repository pour la gestion des séances en base de données.
 * Noms de tables et colonnes alignés sur le MLD : table `seance`,
 * colonnes id_seance, type_activite, duree (TIME), equipement,
 * id_salle (FK), id_adherent (FK).
 */
class SeanceRepository implements SeanceRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Hydrate un objet Seance depuis une ligne SQL.
     * La colonne `duree` est au format TIME MySQL ("HH:MM:SS").
     */
    private function hydrate(array $row): Seance
    {
        return new Seance(
            idSeance:     $row['id_seance'],
            typeActivite: $row['type_activite'],
            duree:        $row['duree'],
            equipement:   $row['equipement'] ?? null,
            idSalle:      $row['id_salle'],
            idAdherent:   $row['id_adherent']
        );
    }

    public function findAll(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM seance ORDER BY id_seance DESC"
        );
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function findById(string $idSeance): ?Seance
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM seance WHERE id_seance = :id"
        );
        $stmt->execute([':id' => $idSeance]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function findByAdherentId(string $idAdherent): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM seance WHERE id_adherent = :id ORDER BY id_seance DESC"
        );
        $stmt->execute([':id' => $idAdherent]);
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function findBySalleId(string $idSalle): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM seance WHERE id_salle = :id ORDER BY id_seance DESC"
        );
        $stmt->execute([':id' => $idSalle]);
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function findRecent(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM seance ORDER BY id_seance DESC LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function create(Seance $seance): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO seance (id_seance, type_activite, duree, equipement, id_salle, id_adherent)
             VALUES (:id, :type, :duree, :equipement, :id_salle, :id_adherent)"
        );
        return $stmt->execute([
            ':id'          => $seance->getIdSeance(),
            ':type'        => $seance->getTypeActivite(),
            ':duree'       => $seance->getDuree(),
            ':equipement'  => $seance->getEquipement(),
            ':id_salle'    => $seance->getIdSalle(),
            ':id_adherent' => $seance->getIdAdherent(),
        ]);
    }

    public function update(Seance $seance): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE seance
             SET type_activite = :type, duree = :duree, equipement = :equipement,
                 id_salle = :id_salle, id_adherent = :id_adherent
             WHERE id_seance = :id"
        );
        return $stmt->execute([
            ':id'          => $seance->getIdSeance(),
            ':type'        => $seance->getTypeActivite(),
            ':duree'       => $seance->getDuree(),
            ':equipement'  => $seance->getEquipement(),
            ':id_salle'    => $seance->getIdSalle(),
            ':id_adherent' => $seance->getIdAdherent(),
        ]);
    }

    public function delete(string $idSeance): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM seance WHERE id_seance = :id"
        );
        return $stmt->execute([':id' => $idSeance]);
    }

    public function count(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM seance");
        return (int) $stmt->fetchColumn();
    }

    /**
     * Génère un nouvel identifiant au format 'SE001', 'SE002', etc.
     */
    public function generateNextId(): string
    {
        $stmt = $this->db->query(
            "SELECT id_seance FROM seance ORDER BY id_seance DESC LIMIT 1"
        );
        $last = $stmt->fetchColumn();
        if (!$last) {
            return 'SE001';
        }
        $num = (int) substr($last, 2) + 1;
        return 'SE' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
    }
}