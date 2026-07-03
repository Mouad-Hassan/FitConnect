****FitConnect

Application backend de gestion des adhérents, abonnements et séances pour le réseau de salles de sport FitConnect (4 salles).






****Contexte

Chaque salle du réseau enregistrait manuellement les séances de ses adhérents dans un fichier Excel qui lui était propre (badge d'entrée, type d'activité, durée, équipement utilisé). Cette dispersion des données rendait le croisement d'informations chronophage pour les coachs et empêchait toute vue d'ensemble du réseau.








****Structure du projet

FitConnect


│
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Entities/
│   ├── Repositories/
│   └── Services/
│
├── config/
│   ├── autoload.php
│   └── Database.php
│
├── database/
│   ├── fitconnect.sql
│   ├── MCD.jpg
│   └── MLD.jpg
│
├── public/
│   └── index.php
│
├── views/
│   ├── abonnements/
│   ├── adherents/
│   ├── dashboard/
│   ├── partials/
│   └── seances/
│
├── .gitignore
└── README.md







****Modèle de données (résumé)

Trois entités principales, dérivées du MCD puis du MLD :


Adherent : nom, prénom, coordonnées, salle d'inscription.
Abonnement : type (mensuel / trimestriel / annuel), date de début, date de fin, adhérent associé.
Seance : date, type d'activité, durée, équipement (optionnel), adhérent et salle associés.


****Téchnologie


PHP 8.x
MySQL 8.x (ou MariaDB équivalent)
Extension PDO MySQL activée