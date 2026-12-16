<?php

use app\controllers\ListeController;
use app\controllers\InterventionController;
use app\controllers\SalaireController;

// Page 2 : liste par jour (avec filtre sur la date : /?date=2026-12-08)
Flight::route('GET /', [ ListeController::class, 'index' ]);

// Page 1 : saisie d'une intervention
Flight::route('GET /intervention',  [ InterventionController::class, 'saisieForm' ]);
Flight::route('POST /intervention', [ InterventionController::class, 'saisieSave' ]);

// Page 3 : salaire journalier + modification des pourcentages
Flight::route('GET /salaires',        [ SalaireController::class, 'index' ]);
Flight::route('POST /salaires/taux',  [ SalaireController::class, 'tauxSave' ]);