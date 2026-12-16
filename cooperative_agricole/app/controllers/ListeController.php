<?php

namespace app\controllers;

use flight\Engine;
use app\models\ListeModel;

class ListeController {

    protected Engine $app;

    public function __construct($app){
        $this->app = $app;
    }

    // Page : liste par jour des tracteurs et chauffeurs, avec filtre sur la date
    public function index() {
        $date = '';
        if (isset($_GET['date'])) {
            $date = $_GET['date'];
        }

        $model = new ListeModel($this->app->db());
        $lignes = $model->getListeParJour($date);

        $this->app->render('layout/header', [ 'title' => 'Liste par jour - Coopérative de tracteurs' ]);
        $this->app->render('liste/liste', [ 'lignes' => $lignes, 'date' => $date ]);
        $this->app->render('layout/footer');
    }
}