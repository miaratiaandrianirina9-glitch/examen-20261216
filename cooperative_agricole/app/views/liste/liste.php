<main>
        <div class="container">
            <h1>Liste par jour des tracteurs et chauffeurs</h1>

            <form method="get" action="/" class="filtre">
                <label for="date">Filtrer par date :</label>
                <input type="date" id="date" name="date" value="<?= htmlspecialchars($date) ?>">
                <button type="submit">Filtrer</button>
                <a href="/">Tout afficher</a>
            </form>

            <?php if (empty($lignes)) { ?>
                <?php if ($date != '') { ?>
                    <p>Aucune intervention le <?= htmlspecialchars($date) ?>.</p>
                <?php } else { ?>
                    <p>Aucune intervention enregistrée.</p>
                <?php } ?>
            <?php } else { ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Tracteur</th>
                            <th>Chauffeur</th>
                            <th class="num">Hectares travaillés</th>
                            <th class="num">Recette (Ar)</th>
                            <th class="num">Gasoil (Ar)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lignes as $l) { ?>
                        <tr>
                            <td><?= $l['date_jour'] ?></td>
                            <td><?= htmlspecialchars($l['tracteur']) ?></td>
                            <td><?= htmlspecialchars($l['chauffeur']) ?></td>
                            <td class="num"><?= number_format($l['hectares'], 1, ',', ' ') ?></td>
                            <td class="num"><?= number_format($l['montant_recette'], 0, ',', ' ') ?></td>
                            <td class="num"><?= number_format($l['montant_gasoil'], 0, ',', ' ') ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } ?>
        </div>
    </main>