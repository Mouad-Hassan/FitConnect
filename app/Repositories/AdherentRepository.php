<?php

declare(strict_types=1);

namespace FitConnect\Repositories;

use FitConnect\Config\Database;
use FitConnect\Entities\Adherent;
use PDO;

/**
 * Repository pour la gestion des adhérents en base de données.
 * Toutes les requêtes sont paramétrées pour prévenir les injections SQL.
 * Noms de tables et colonnes alignés sur le MLD : table `adherent`,
 * colonnes id_adherent, nom, prenom, email, id_salle.
 */
class AdherentRepository implements AdherentRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Hydrate un objet Adherent à partir d'un tableau de données (ligne SQL).
     */
    private function hydrate(array $row): Adherent
    {
        return new Adherent(
            idAdherent: $row['id_adherent'],
            nom:        $row['nom'],
            prenom:     $row['prenom'],
            email:      $row['email'],
            idSalle:    $row['id_salle']
        );
    }

    public function findAll(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM adherent ORDER BY nom, prenom"
        );
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function findById(string $idAdherent): ?Adherent
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM adherent WHERE id_adherent = :id"
        );
        $stmt->execute([':id' => $idAdherent]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function findByEmail(string $email): ?Adherent
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM adherent WHERE email = :email"
        );
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function create(Adherent $adherent): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO adherent (id_adherent, nom, prenom, email, id_salle)
             VALUES (:id, :nom, :prenom, :email, :id_salle)"
        );
        return $stmt->execute([
            ':id'       => $adherent->getIdAdherent(),
            ':nom'      => $adherent->getNom(),
            ':prenom'   => $adherent->getPrenom(),
            ':email'    => $adherent->getEmail(),
            ':id_salle' => $adherent->getIdSalle(),
        ]);
    }

    public function update(Adherent $adherent): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE adherent
             SET nom = :nom, prenom = :prenom, email = :email, id_salle = :id_salle
             WHERE id_adherent = :id"
        );
        return $stmt->execute([
            ':id'       => $adherent->getIdAdherent(),
            ':nom'      => $adherent->getNom(),
            ':prenom'   => $adherent->getPrenom(),
            ':email'    => $adherent->getEmail(),
            ':id_salle' => $adherent->getIdSalle(),
        ]);
    }

    public function delete(string $idAdherent): bool
    {
        // La contrainte FK en DB protège la suppression si des séances/abonnements existent.
        // Le service vérifie en amont, mais on capture aussi l'exception PDO.
        try {
            $stmt = $this->db->prepare(
                "DELETE FROM adherent WHERE id_adherent = :id"
            );
            return $stmt->execute([':id' => $idAdherent]);
        } catch (\PDOException $e) {
            // Violation de contrainte d'intégrité référentielle
            return false;
        }
    }

    public function hasSeances(string $idAdherent): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM seance WHERE id_adherent = :id"
        );
        $stmt->execute([':id' => $idAdherent]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function count(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM adherent");
        return (int) $stmt->fetchColumn();
    }

    /**
     * Génère un nouvel identifiant au format 'A001', 'A002', etc.
     */
    public function generateNextId(): string
    {
        $stmt = $this->db->query(
            "SELECT id_adherent FROM adherent ORDER BY id_adherent DESC LIMIT 1"
        );
        $last = $stmt->fetchColumn();
        if (!$last) {
            return 'A001';
        }
        $num = (int) substr($last, 1) + 1;
        return 'A' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
    }
}