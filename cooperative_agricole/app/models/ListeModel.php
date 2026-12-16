<?php

namespace app\models;

class ListeModel {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Demande 1 : liste par jour des tracteurs et du chauffeur correspondant
    // (hectares travaillés, recette, gasoil). Si $date n'est pas vide : filtre sur ce jour.
    public function getListeParJour($date) {
        $sql = "SELECT a.date_jour,
                       t.nom           AS tracteur,
                       c.nom           AS chauffeur,
                       SUM(p.hectares) AS hectares,
                       SUM(i.recette)  AS montant_recette,
                       SUM(i.gasoil)   AS montant_gasoil
                FROM affectation a
                JOIN tracteur     t ON t.id = a.tracteur_id
                JOIN chauffeur    c ON c.id = a.chauffeur_id
                JOIN intervention i ON i.affectation_id = a.id
                JOIN parcelle     p ON p.id = i.parcelle_id";

        if ($date != '') {
            $sql = $sql . " WHERE a.date_jour = ?";
        }

        $sql = $sql . " GROUP BY a.id, a.date_jour, t.nom, c.nom
                        ORDER BY a.date_jour, t.nom";

        $requete = $this->db->prepare($sql);
        if ($date != '') {
            $requete->execute([ $date ]);
        } else {
            $requete->execute();
        }
        return $requete->fetchAll();
    }
}