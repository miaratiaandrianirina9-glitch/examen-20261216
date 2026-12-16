<?php

namespace app\models;

class InterventionModel {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // ---------- Listes pour les listes déroulantes ----------
    public function getTracteurs() {
        return $this->db->query("SELECT id, nom FROM tracteur ORDER BY nom")->fetchAll();
    }

    public function getChauffeurs() {
        return $this->db->query("SELECT id, nom FROM chauffeur ORDER BY nom")->fetchAll();
    }

    public function getParcelles() {
        return $this->db->query("SELECT p.id, p.nom, p.hectares, c.nom AS client
                                 FROM parcelle p
                                 JOIN client c ON c.id = p.client_id
                                 ORDER BY p.nom")->fetchAll();
    }

    // ---------- Vérifications ----------
    // Panne du tracteur à cette date ? (bornes incluses)
    public function tracteurEnPanne($tracteurId, $date) {
        $requete = $this->db->prepare("SELECT id FROM panne
                                       WHERE tracteur_id = ? AND date_debut <= ? AND date_fin >= ?");
        $requete->execute([ $tracteurId, $date, $date ]);
        return $requete->fetch() != false;
    }

    // Affectation exacte (jour, tracteur, chauffeur) : false si elle n'existe pas
    public function getAffectation($date, $tracteurId, $chauffeurId) {
        $requete = $this->db->prepare("SELECT id FROM affectation
                                       WHERE date_jour = ? AND tracteur_id = ? AND chauffeur_id = ?");
        $requete->execute([ $date, $tracteurId, $chauffeurId ]);
        return $requete->fetch();
    }

    // Chauffeur qui conduit déjà ce tracteur ce jour-là (false si aucun)
    public function getChauffeurDuTracteur($date, $tracteurId) {
        $requete = $this->db->prepare("SELECT c.nom AS chauffeur
                                       FROM affectation a
                                       JOIN chauffeur c ON c.id = a.chauffeur_id
                                       WHERE a.date_jour = ? AND a.tracteur_id = ?");
        $requete->execute([ $date, $tracteurId ]);
        return $requete->fetch();
    }

    // Tracteur que ce chauffeur conduit déjà ce jour-là (false si aucun)
    public function getTracteurDuChauffeur($date, $chauffeurId) {
        $requete = $this->db->prepare("SELECT t.nom AS tracteur
                                       FROM affectation a
                                       JOIN tracteur t ON t.id = a.tracteur_id
                                       WHERE a.date_jour = ? AND a.chauffeur_id = ?");
        $requete->execute([ $date, $chauffeurId ]);
        return $requete->fetch();
    }

    // Une autre intervention de cette affectation se déroule-t-elle en même temps ?
    public function interventionChevauche($affectationId, $debut, $fin) {
        $requete = $this->db->prepare("SELECT id FROM intervention
                                       WHERE affectation_id = ? AND debut < ? AND fin > ?");
        $requete->execute([ $affectationId, $fin, $debut ]);
        return $requete->fetch() != false;
    }

    // ---------- Enregistrements ----------
    public function creerAffectation($date, $tracteurId, $chauffeurId) {
        $requete = $this->db->prepare("INSERT INTO affectation (date_jour, tracteur_id, chauffeur_id)
                                       VALUES (?, ?, ?)");
        $requete->execute([ $date, $tracteurId, $chauffeurId ]);
        return $this->db->lastInsertId();
    }

    public function ajouterIntervention($affectationId, $parcelleId, $debut, $fin, $recette, $gasoil) {
        $requete = $this->db->prepare("INSERT INTO intervention
                                       (affectation_id, parcelle_id, debut, fin, recette, gasoil)
                                       VALUES (?, ?, ?, ?, ?, ?)");
        $requete->execute([ $affectationId, $parcelleId, $debut, $fin, $recette, $gasoil ]);
    }
}