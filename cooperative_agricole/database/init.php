<?php
// Crée la base SQLite et les données de test : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = OFF');

// Suppression dans l'ordre inverse des dépendances
foreach (['intervention', 'panne', 'affectation', 'parametre_salaire',
          'parcelle', 'client', 'chauffeur', 'tracteur'] as $table) {
    $pdo->exec("DROP TABLE IF EXISTS $table");
}
$pdo->exec('PRAGMA foreign_keys = ON');

// ---------------------------------------------------------
// Tables
// ---------------------------------------------------------

// Recette minimum journalière : propre à chaque tracteur
$pdo->exec('CREATE TABLE tracteur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    recette_minimum REAL NOT NULL
)');

$pdo->exec('CREATE TABLE chauffeur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE client (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)');

// Surface connue à l'avance pour chaque parcelle
$pdo->exec('CREATE TABLE parcelle (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    hectares REAL NOT NULL,
    client_id INTEGER NOT NULL,
    FOREIGN KEY (client_id) REFERENCES client(id),
    CHECK (hectares > 0)
)');

// Quel chauffeur conduit quel tracteur, jour par jour
// (un chauffeur peut changer de tracteur d'un jour à l'autre, pas en cours de journée)
$pdo->exec('CREATE TABLE affectation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_jour TEXT NOT NULL,
    tracteur_id INTEGER NOT NULL,
    chauffeur_id INTEGER NOT NULL,
    UNIQUE (date_jour, tracteur_id),
    UNIQUE (date_jour, chauffeur_id),
    FOREIGN KEY (tracteur_id) REFERENCES tracteur(id),
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeur(id)
)');

$pdo->exec('CREATE TABLE intervention (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    affectation_id INTEGER NOT NULL,
    parcelle_id INTEGER NOT NULL,
    debut TEXT NOT NULL,
    fin TEXT NOT NULL,
    recette REAL NOT NULL,
    gasoil REAL NOT NULL,
    FOREIGN KEY (affectation_id) REFERENCES affectation(id),
    FOREIGN KEY (parcelle_id) REFERENCES parcelle(id),
    CHECK (fin > debut)
)');

// Périodes de panne d\'un tracteur (bornes incluses)
$pdo->exec('CREATE TABLE panne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tracteur_id INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL,
    FOREIGN KEY (tracteur_id) REFERENCES tracteur(id),
    CHECK (date_fin >= date_debut)
)');

// Pourcentages de salaire historisés : chaque modification AJOUTE une ligne
// avec sa date d\'effet, les anciens salaires gardent donc leur ancien taux.
$pdo->exec('CREATE TABLE parametre_salaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_effet TEXT NOT NULL UNIQUE,    -- permet de garder l\'historique
    taux_haut REAL NOT NULL,
    taux_bas REAL NOT NULL
)');

// ---------------------------------------------------------
// Données de test
// ---------------------------------------------------------
$pdo->beginTransaction();

$st = $pdo->prepare('INSERT INTO tracteur (id, nom, recette_minimum) VALUES (?,?,?)');
foreach ([
    [1, 'John Deere 5075', 80000],
    [2, 'Massey Ferguson 290', 60000],
    [3, 'New Holland TD5', 100000],
] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO chauffeur (id, nom) VALUES (?,?)');
foreach ([
    [1, 'Rabe Solo'], [2, 'Randria Hery'], [3, 'Rakoto Tojo'],
] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO client (id, nom) VALUES (?,?)');
foreach ([
    [1, 'Rasolo Jean'], [2, 'Coopérative Vinany'], [3, 'Ramanana Paul'],
] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO parcelle (id, nom, hectares, client_id) VALUES (?,?,?,?)');
foreach ([
    [1, 'Parcelle d\'Antanety',        3.5, 1],
    [2, 'Parcelle de Vinaninkarena',   5.0, 2],
    [3, 'Parcelle d\'Ambohimena',      2.0, 3],
    [4, 'Parcelle de Mandrosoa',       4.5, 1],
    [5, 'Parcelle de Tsarahonenana',   6.0, 2],
    [6, 'Parcelle de Fenomanana',      3.0, 3],
] as $row) { $st->execute($row); }

// Pourcentages de départ : 20 % si recette >= minimum, 6 % sinon
$st = $pdo->prepare('INSERT INTO parametre_salaire (date_effet, taux_haut, taux_bas) VALUES (?,?,?)');
foreach ([['2026-01-01', 20, 6]] as $row) { $st->execute($row); }

// Pannes (les tracteurs en panne ne sont pas affectés ces jours-là)
//  - tracteur 1 : du 30/11 au 01/12 (à cheval sur deux mois)
//  - tracteur 2 : du 07/12 au 08/12 (se termine le 1er jour de test)
//  - tracteur 3 : du 09/12 au 10/12 (commence le 2e jour de test)
$st = $pdo->prepare('INSERT INTO panne (tracteur_id, date_debut, date_fin) VALUES (?,?,?)');
foreach ([
    [1, '2026-11-30', '2026-12-01'],
    [2, '2026-12-07', '2026-12-08'],
    [3, '2026-12-09', '2026-12-10'],
] as $row) { $st->execute($row); }

// Affectations (id, jour, tracteur, chauffeur)
$st = $pdo->prepare('INSERT INTO affectation (id, date_jour, tracteur_id, chauffeur_id) VALUES (?,?,?,?)');
foreach ([
    [1, '2026-12-08', 1, 1],
    [2, '2026-12-08', 3, 2],
    [3, '2026-12-09', 1, 2],
    [4, '2026-12-09', 2, 1],
    [5, '2026-12-10', 1, 3],
    [6, '2026-12-10', 2, 1],
] as $row) { $st->execute($row); }

// Interventions (affectation, parcelle, début, fin, recette, gasoil)
$st = $pdo->prepare('INSERT INTO intervention
    (affectation_id, parcelle_id, debut, fin, recette, gasoil) VALUES (?,?,?,?,?,?)');
foreach ([
    // 08/12
    [1, 1, '2026-12-08 08:00:00', '2026-12-08 11:00:00', 50000, 12000],
    [1, 4, '2026-12-08 13:00:00', '2026-12-08 17:00:00', 60000, 16000],
    [2, 2, '2026-12-08 08:30:00', '2026-12-08 12:30:00', 70000, 20000],
    [2, 6, '2026-12-08 14:00:00', '2026-12-08 16:30:00', 20000,  8000],
    // 09/12
    [3, 5, '2026-12-09 07:30:00', '2026-12-09 12:00:00', 90000, 25000],
    [3, 3, '2026-12-09 13:30:00', '2026-12-09 15:30:00', 25000,  7000],
    [4, 1, '2026-12-09 08:00:00', '2026-12-09 11:30:00', 45000, 14000],
    [4, 6, '2026-12-09 13:00:00', '2026-12-09 15:30:00', 15000,  5000],
    // 10/12
    [5, 2, '2026-12-10 08:00:00', '2026-12-10 12:00:00', 62000, 18000],
    [5, 4, '2026-12-10 13:30:00', '2026-12-10 17:30:00', 50000, 15000],
    [6, 3, '2026-12-10 09:00:00', '2026-12-10 11:00:00', 20000,  6000],
    [6, 5, '2026-12-10 12:30:00', '2026-12-10 17:00:00', 85000, 22000],
] as $row) { $st->execute($row); }

$pdo->commit();
echo "Base créée : database/app.sqlite\n";

// Etudiant iray no mandefa ilay journal
// Commit a chaque partie
// Ny etudiant tsirairay no mandefa ny projet par etape tsikelikely