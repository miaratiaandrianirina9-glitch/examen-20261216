<main>
        <div class="container">
            <h1>Salaire journalier des chauffeurs</h1>

            <?php if (empty($lignes)) { ?>
                <p>Aucune intervention enregistrée.</p>
            <?php } else { ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Chauffeur</th>
                            <th>Tracteur</th>
                            <th class="num">Recette du jour (Ar)</th>
                            <th class="num">Recette minimum (Ar)</th>
                            <th class="num">Taux (%)</th>
                            <th class="num">Salaire (Ar)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lignes as $l) { ?>
                        <tr>
                            <td><?= $l['date_jour'] ?></td>
                            <td><?= htmlspecialchars($l['chauffeur']) ?></td>
                            <td><?= htmlspecialchars($l['tracteur']) ?></td>
                            <td class="num"><?= number_format($l['recette_jour'], 0, ',', ' ') ?></td>
                            <td class="num"><?= number_format($l['recette_minimum'], 0, ',', ' ') ?></td>
                            <td class="num"><?= $l['taux_applique'] ?></td>
                            <td class="num"><?= number_format($l['salaire'], 0, ',', ' ') ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } ?>

            <h2>Pourcentages de salaire</h2>
            <p>Chaque ligne s'applique à partir de sa date d'effet. Les jours précédents gardent l'ancien taux.</p>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date d'effet</th>
                            <th class="num">Recette &ge; minimum (%)</th>
                            <th class="num">Recette &lt; minimum (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($parametres as $p) { ?>
                        <tr>
                            <td><?= $p['date_effet'] ?></td>
                            <td class="num"><?= $p['taux_haut'] ?></td>
                            <td class="num"><?= $p['taux_bas'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <h2>Modifier les pourcentages</h2>

            <?php if ($erreur != '') { ?>
                <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php } ?>

            <form method="post" action="/salaires/taux" class="formulaire">
                <label>Date d'effet
                    <input type="date" name="date_effet" value="<?= htmlspecialchars($v['date_effet']) ?>">
                </label>
                <label>Pourcentage si recette &ge; minimum (%)
                    <input type="number" step="0.01" name="taux_haut" value="<?= htmlspecialchars($v['taux_haut']) ?>">
                </label>
                <label>Pourcentage si recette &lt; minimum (%)
                    <input type="number" step="0.01" name="taux_bas" value="<?= htmlspecialchars($v['taux_bas']) ?>">
                </label>
                <button type="submit">Enregistrer</button>
            </form>
        </div>
    </main>