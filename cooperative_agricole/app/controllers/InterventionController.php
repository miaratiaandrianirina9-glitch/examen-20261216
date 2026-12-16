<?php

namespace app\controllers;

use flight\Engine;
use app\models\InterventionModel;

class InterventionController {

    protected Engine $app;

    public function __construct($app){
        $this->app = $app;
    }

    // Lit une valeur envoyée par le formulaire ('' si elle est absente)
    private function post($nom) {
        if (isset($_POST[$nom])) {
            return $_POST[$nom];
        }
        return '';
    }

    // Affiche le formulaire (avec les listes déroulantes)
    private function afficher($v, $erreur) {
        $model = new InterventionModel($this->app->db());

        $this->app->render('layout/header', [ 'title' => 'Nouvelle intervention - Coopérative de tracteurs' ]);
        $this->app->render('intervention/saisie', [
            'v'         => $v,
            'erreur'    => $erreur,
            'tracteurs' => $model->getTracteurs(),
            'chauffeurs'=> $model->getChauffeurs(),
            'parcelles' => $model->getParcelles()
        ]);
        $this->app->render('layout/footer');
    }

    public function saisieForm() {
        $v = [
            'tracteur_id' => '', 'chauffeur_id' => '', 'parcelle_id' => '',
            'date_debut' => '', 'heure_debut' => '', 'date_fin' => '', 'heure_fin' => '',
            'recette' => '', 'gasoil' => ''
        ];
        $this->afficher($v, '');
    }

    public function saisieSave() {
        $v = [
            'tracteur_id'  => $this->post('tracteur_id'),
            'chauffeur_id' => $this->post('chauffeur_id'),
            'parcelle_id'  => $this->post('parcelle_id'),
            'date_debut'   => $this->post('date_debut'),
            'heure_debut'  => $this->post('heure_debut'),
            'date_fin'     => $this->post('date_fin'),
            'heure_fin'    => $this->post('heure_fin'),
            'recette'      => $this->post('recette'),
            'gasoil'       => $this->post('gasoil')
        ];
        $model = new InterventionModel($this->app->db());
        $erreur = '';
        $affectationId = 0;

        // Début et fin au format AAAA-MM-JJ HH:MM:SS (comme dans la base)
        $debut = $v['date_debut'] . ' ' . $v['heure_debut'] . ':00';
        $fin   = $v['date_fin'] . ' ' . $v['heure_fin'] . ':00';

        // 1) Vérifications simples
        $vide = false;
        foreach ($v as $valeur) {
            if ($valeur == '') {
                $vide = true;
            }
        }

        if ($vide) {
            $erreur = 'Tous les champs sont obligatoires.';
        } else if (!is_numeric($v['recette']) || !is_numeric($v['gasoil'])) {
            $erreur = 'La recette et le gasoil doivent être des nombres.';
        } else if ($v['recette'] < 0 || $v['gasoil'] < 0) {
            $erreur = 'La recette et le gasoil ne peuvent pas être négatifs.';
        } else if ($fin <= $debut) {
            $erreur = 'La fin de l\'intervention doit être après son début.';
        }

        // 2) Vérifications avec la base (le jour de l'intervention = sa date de début)
        if ($erreur == '') {
            $jour = $v['date_debut'];

            if ($model->tracteurEnPanne($v['tracteur_id'], $jour)) {
                $erreur = 'Ce tracteur est en panne le ' . $jour . '.';
            } else {
                $affectation = $model->getAffectation($jour, $v['tracteur_id'], $v['chauffeur_id']);

                if ($affectation != false) {
                    // Le couple chauffeur / tracteur existe déjà pour ce jour
                    $affectationId = $affectation['id'];
                    if ($model->interventionChevauche($affectationId, $debut, $fin)) {
                        $erreur = 'Cette intervention chevauche une autre intervention du même tracteur ce jour-là.';
                    }
                } else {
                    // Nouveau couple : le tracteur et le chauffeur doivent être libres ce jour-là
                    $chauffeurPris = $model->getChauffeurDuTracteur($jour, $v['tracteur_id']);
                    $tracteurPris  = $model->getTracteurDuChauffeur($jour, $v['chauffeur_id']);

                    if ($chauffeurPris != false) {
                        $erreur = 'Ce tracteur est déjà conduit par ' . $chauffeurPris['chauffeur'] . ' le ' . $jour . '.';
                    } else if ($tracteurPris != false) {
                        $erreur = 'Ce chauffeur conduit déjà le tracteur ' . $tracteurPris['tracteur'] . ' le ' . $jour . '.';
                    }
                }
            }
        }

        if ($erreur != '') {
            $this->afficher($v, $erreur);
            return;
        }

        // 3) Enregistrement
        if ($affectationId == 0) {
            $affectationId = $model->creerAffectation($v['date_debut'], $v['tracteur_id'], $v['chauffeur_id']);
        }
        $model->ajouterIntervention($affectationId, $v['parcelle_id'], $debut, $fin, $v['recette'], $v['gasoil']);

        // On affiche la liste du jour concerné
        $this->app->redirect('/?date=' . urlencode($v['date_debut']));
    }
}