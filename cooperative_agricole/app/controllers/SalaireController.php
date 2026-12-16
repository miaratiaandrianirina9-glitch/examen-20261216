<?php

namespace app\controllers;

use flight\Engine;
use app\models\SalaireModel;

class SalaireController {

    protected Engine $app;

    public function __construct($app){
        $this->app = $app;
    }

    // Affiche la page : salaires + historique des pourcentages + formulaire
    private function afficher($v, $erreur) {
        $model = new SalaireModel($this->app->db());

        $this->app->render('layout/header', [ 'title' => 'Salaires - Coopérative de tracteurs' ]);
        $this->app->render('salaire/salaire', [
            'lignes'     => $model->getSalairesJournaliers(),
            'parametres' => $model->getParametres(),
            'v'          => $v,
            'erreur'     => $erreur
        ]);
        $this->app->render('layout/footer');
    }

    // Page : salaire journalier de chaque chauffeur
    public function index() {
        $v = [ 'date_effet' => '', 'taux_haut' => '', 'taux_bas' => '' ];
        $this->afficher($v, '');
    }

    // Formulaire : modifier les pourcentages (on ajoute une ligne avec une date d'effet)
    public function tauxSave() {
        $v = [ 'date_effet' => '', 'taux_haut' => '', 'taux_bas' => '' ];
        foreach ($v as $nom => $valeur) {
            if (isset($_POST[$nom])) {
                $v[$nom] = $_POST[$nom];
            }
        }

        $model = new SalaireModel($this->app->db());
        $erreur = '';

        if ($v['date_effet'] == '' || $v['taux_haut'] == '' || $v['taux_bas'] == '') {
            $erreur = 'Tous les champs sont obligatoires.';
        } else if (!is_numeric($v['taux_haut']) || !is_numeric($v['taux_bas'])) {
            $erreur = 'Les pourcentages doivent être des nombres.';
        } else if ($v['taux_haut'] < 0 || $v['taux_haut'] > 100 || $v['taux_bas'] < 0 || $v['taux_bas'] > 100) {
            $erreur = 'Les pourcentages doivent être compris entre 0 et 100.';
        } else if ($model->parametreExiste($v['date_effet'])) {
            $erreur = 'Des pourcentages existent déjà pour cette date d\'effet.';
        }

        if ($erreur != '') {
            $this->afficher($v, $erreur);
            return;
        }

        $model->ajouterParametre($v['date_effet'], $v['taux_haut'], $v['taux_bas']);
        $this->app->redirect('/salaires');
    }
}