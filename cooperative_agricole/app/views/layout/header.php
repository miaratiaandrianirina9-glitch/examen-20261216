<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Coopérative de tracteurs') ?></title>
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/tableau.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="/" class="logo">Coopérative de tracteurs</a>
                <ul class="menu">
                    <li><a href="/">Liste par jour</a></li>
                    <li><a href="/intervention">Nouvelle intervention</a></li>
                    <li><a href="/salaires">Salaires</a></li>
                </ul>
            </nav>
        </div>
    </header>