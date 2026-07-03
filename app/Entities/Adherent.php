<?php

declare(strict_types=1);

namespace FitConnect\Entities;

/**
 * Entité Adherent - Représente un adhérent du réseau FitConnect.
 * Reflète fidèlement la table `adherent` du MLD :
 *   id_adherent (VARCHAR), nom, prenom, email, id_salle (VARCHAR FK -> salle).
 * Règle : chaque adhérent possède une salle d'inscription parmi les 4 salles du réseau.
 */
class Adherent
{
    private string $idAdherent;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $idSalle;

    public function __construct(
        string $idAdherent,
        string $nom,
        string $prenom,
        string $email,
        string $idSalle
    ) {
        $this->idAdherent = $idAdherent;
        $this->nom        = $nom;
        $this->prenom     = $prenom;
        $this->email      = $email;
        $this->idSalle    = $idSalle;
    }

    // --- Getters ---

    public function getIdAdherent(): string
    {
        return $this->idAdherent;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getIdSalle(): string
    {
        return $this->idSalle;
    }

    // --- Setters ---

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setIdSalle(string $idSalle): void
    {
        $this->idSalle = $idSalle;
    }

    // --- Méthodes métier ---

    /**
     * Retourne le nom complet (prénom + nom).
     */
    public function getNomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    /**
     * Sérialise l'entité en tableau associatif (utile pour debug / tests).
     */
    public function toArray(): array
    {
        return [
            'id_adherent' => $this->idAdherent,
            'nom'         => $this->nom,
            'prenom'      => $this->prenom,
            'nom_complet' => $this->getNomComplet(),
            'email'       => $this->email,
            'id_salle'    => $this->idSalle,
        ];
    }
}