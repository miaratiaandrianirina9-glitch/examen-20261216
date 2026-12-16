<main>
        <div class="container">
            <h1>Nouvelle intervention</h1>

            <?php if ($erreur != '') { ?>
                <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php } ?>

            <form method="post" action="/intervention" class="formulaire">
                <label>Tracteur
                    <select name="tracteur_id">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($tracteurs as $t) { ?>
                            <option value="<?= $t['id'] ?>" <?= $v['tracteur_id'] == $t['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['nom']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </label>
                <label>Chauffeur
                    <select name="chauffeur_id">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($chauffeurs as $c) { ?>
                            <option value="<?= $c['id'] ?>" <?= $v['chauffeur_id'] == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nom']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </label>
                <label>Parcelle
                    <select name="parcelle_id">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($parcelles as $p) { ?>
                            <option value="<?= $p['id'] ?>" <?= $v['parcelle_id'] == $p['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nom']) ?> (<?= $p['hectares'] ?> ha - <?= htmlspecialchars($p['client']) ?>)
                            </option>
                        <?php } ?>
                    </select>
                </label>
                <label>Date de début
                    <input type="date" name="date_debut" value="<?= htmlspecialchars($v['date_debut']) ?>">
                </label>
                <label>Heure de début
                    <input type="time" name="heure_debut" value="<?= htmlspecialchars($v['heure_debut']) ?>">
                </label>
                <label>Date de fin
                    <input type="date" name="date_fin" value="<?= htmlspecialchars($v['date_fin']) ?>">
                </label>
                <label>Heure de fin
                    <input type="time" name="heure_fin" value="<?= htmlspecialchars($v['heure_fin']) ?>">
                </label>
                <label>Recette (prix facturé au client, en Ar)
                    <input type="number" step="1" name="recette" value="<?= htmlspecialchars($v['recette']) ?>">
                </label>
                <label>Gasoil consommé (en Ar)
                    <input type="number" step="1" name="gasoil" value="<?= htmlspecialchars($v['gasoil']) ?>">
                </label>
                <button type="submit">Enregistrer</button>
            </form>
        </div>
    </main>