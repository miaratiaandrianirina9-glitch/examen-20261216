<?php

namespace app\models;

class SalaireModel {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Tous les pourcentages, du plus ancien au plus récent
    public function getParametres() {
        return $this->db->query("SELECT date_effet, taux_haut, taux_bas
                                 FROM parametre_salaire
                                 ORDER BY date_effet")->fetchAll();
    }

    // Demande 5 : salaire journalier de chaque chauffeur
    // recette journalière = total des recettes du tracteur pour la journée
    public function getSalairesJournaliers() {
        // 1) recette de chaque affectation (un jour, un tracteur, un chauffeur)
        $lignes = $this->db->query("SELECT a.date_jour,
                                           c.nom             AS chauffeur,
                                           t.nom             AS tracteur,
                                           t.recette_minimum,
                                           SUM(i.recette)    AS recette_jour
                                    FROM affectation a
                                    JOIN tracteur     t ON t.id = a.tracteur_id
                                    JOIN chauffeur    c ON c.id = a.chauffeur_id
                                    JOIN intervention i ON i.affectation_id = a.id
                                    GROUP BY a.id, a.date_jour, c.nom, t.nom, t.recette_minimum
                                    ORDER BY a.date_jour, c.nom")->fetchAll();

        // 2) tous les pourcentages, du plus ancien au plus récent
        $parametres = $this->getParametres();

        // 3) pour chaque ligne : on prend le taux en vigueur à la date du jour
        $resultat = [];
        foreach ($lignes as $l) {
            $param = null;
            foreach ($parametres as $p) {
                if ($p['date_effet'] <= $l['date_jour']) {
                    $param = $p;   // le dernier qui convient est le plus récent
                }
            }

            $taux = 0;
            if ($param != null) {
                if ($l['recette_jour'] >= $l['recette_minimum']) {
                    $taux = $param['taux_haut'];
                } else {
                    $taux = $param['taux_bas'];
                }
            }

            $l['taux_applique'] = $taux;
            $l['salaire']       = $l['recette_jour'] * $taux / 100;
            $resultat[] = $l;
        }
        return $resultat;
    }

    public function parametreExiste($dateEffet) {
        $requete = $this->db->prepare("SELECT id FROM parametre_salaire WHERE date_effet = ?");
        $requete->execute([ $dateEffet ]);
        return $requete->fetch() != false;
    }

    // On AJOUTE une nouvelle ligne (on ne modifie jamais l'ancienne) :
    // les anciens salaires gardent ainsi leur ancien taux.
    public function ajouterParametre($dateEffet, $tauxHaut, $tauxBas) {
        $requete = $this->db->prepare("INSERT INTO parametre_salaire (date_effet, taux_haut, taux_bas)
                                       VALUES (?, ?, ?)");
        $requete->execute([ $dateEffet, $tauxHaut, $tauxBas ]);
    }
}