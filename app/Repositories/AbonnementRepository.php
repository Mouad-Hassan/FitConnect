<?php

declare(strict_types=1);

namespace FitConnect\Repositories;

use FitConnect\Config\Database;
use FitConnect\Entities\Abonnement;
use PDO;

/**
 * Repository pour la gestion des abonnements en base de données.
 * Noms de tables et colonnes alignés sur le MLD : table `abonnement`,
 * colonnes id_abonnement, type_abonnement, date_debut, date_fin, id_adherent.
 * Règle BD : contrainte UNIQUE sur id_adherent → 1 seul abonnement par adhérent.
 */
class AbonnementRepository implements AbonnementRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Hydrate un objet Abonnement depuis une ligne SQL.
     */
    private function hydrate(array $row): Abonnement
    {
        return new Abonnement(
            idAbonnement:   $row['id_abonnement'],
            typeAbonnement: $row['type_abonnement'],
            dateDebut:      new \DateTime($row['date_debut']),
            dateFin:        new \DateTime($row['date_fin']),
            idAdherent:     $row['id_adherent']
        );
    }

    public function findAll(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM abonnement ORDER BY date_debut DESC"
        );
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function findById(string $idAbonnement): ?Abonnement
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM abonnement WHERE id_abonnement = :id"
        );
        $stmt->execute([':id' => $idAbonnement]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function findByAdherentId(string $idAdherent): ?Abonnement
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM abonnement WHERE id_adherent = :id_adherent LIMIT 1"
        );
        $stmt->execute([':id_adherent' => $idAdherent]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function findActiveByAdherentId(string $idAdherent): ?Abonnement
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM abonnement
             WHERE id_adherent = :id_adherent
               AND date_debut <= CURDATE()
               AND date_fin   >= CURDATE()
             LIMIT 1"
        );
        $stmt->execute([':id_adherent' => $idAdherent]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function create(Abonnement $abonnement): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO abonnement (id_abonnement, type_abonnement, date_debut, date_fin, id_adherent)
             VALUES (:id, :type, :debut, :fin, :id_adherent)"
        );
        return $stmt->execute([
            ':id'          => $abonnement->getIdAbonnement(),
            ':type'        => $abonnement->getTypeAbonnement(),
            ':debut'       => $abonnement->getDateDebut()->format('Y-m-d'),
            ':fin'         => $abonnement->getDateFin()->format('Y-m-d'),
            ':id_adherent' => $abonnement->getIdAdherent(),
        ]);
    }

    public function update(Abonnement $abonnement): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE abonnement
             SET type_abonnement = :type, date_debut = :debut, date_fin = :fin
             WHERE id_abonnement = :id"
        );
        return $stmt->execute([
            ':id'    => $abonnement->getIdAbonnement(),
            ':type'  => $abonnement->getTypeAbonnement(),
            ':debut' => $abonnement->getDateDebut()->format('Y-m-d'),
            ':fin'   => $abonnement->getDateFin()->format('Y-m-d'),
        ]);
    }

    public function delete(string $idAbonnement): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM abonnement WHERE id_abonnement = :id"
        );
        return $stmt->execute([':id' => $idAbonnement]);
    }

    public function hasAbonnement(string $idAdherent): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM abonnement WHERE id_adherent = :id"
        );
        $stmt->execute([':id' => $idAdherent]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function count(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM abonnement");
        return (int) $stmt->fetchColumn();
    }

    /**
     * Génère un nouvel identifiant au format 'AB001', 'AB002', etc.
     */
    public function generateNextId(): string
    {
        $stmt = $this->db->query(
            "SELECT id_abonnement FROM abonnement ORDER BY id_abonnement DESC LIMIT 1"
        );
        $last = $stmt->fetchColumn();
        if (!$last) {
            return 'AB001';
        }
        $num = (int) substr($last, 2) + 1;
        return 'AB' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
    }
}