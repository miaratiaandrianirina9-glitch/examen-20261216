-- =====================================================
-- Requêtes du TP - Coopérative de tracteurs (SQLite)
-- Étape 2 : activité et bénéfices
-- =====================================================

-- -----------------------------------------------------
-- Demande 1) Liste par jour des tracteurs et du chauffeur correspondant,
--            avec hectares travaillés, montant recette, montant gasoil
-- -----------------------------------------------------
SELECT a.date_jour,
       t.nom             AS tracteur,
       c.nom             AS chauffeur,
       SUM(p.hectares)   AS hectares,
       SUM(i.recette)    AS montant_recette,
       SUM(i.gasoil)     AS montant_gasoil
FROM affectation a
JOIN tracteur     t ON t.id = a.tracteur_id
JOIN chauffeur    c ON c.id = a.chauffeur_id
JOIN intervention i ON i.affectation_id = a.id
JOIN parcelle     p ON p.id = i.parcelle_id
GROUP BY a.id, a.date_jour, t.nom, c.nom
ORDER BY a.date_jour, t.nom;

-- -----------------------------------------------------
-- Demande 2) Total du montant bénéfice par tracteur
--            (bénéfice = recette - gasoil)
-- -----------------------------------------------------
SELECT t.nom AS tracteur,
       SUM(i.recette - i.gasoil) AS benefice_total
FROM tracteur t
JOIN affectation  a ON a.tracteur_id = t.id
JOIN intervention i ON i.affectation_id = a.id
GROUP BY t.id, t.nom
ORDER BY benefice_total DESC;

-- -----------------------------------------------------
-- Demande 3) Total du montant bénéfice par jour
-- -----------------------------------------------------
SELECT a.date_jour,
       SUM(i.recette - i.gasoil) AS benefice_total
FROM affectation a
JOIN intervention i ON i.affectation_id = a.id
GROUP BY a.date_jour
ORDER BY a.date_jour;

-- =====================================================
-- Étape 3 : pannes et disponibilité
-- =====================================================

-- -----------------------------------------------------
-- Demande 4) Tracteurs disponibles à une date donnée
--            (= tracteurs qui ne sont pas en panne ce jour-là)
--            Les bornes de la panne sont incluses (BETWEEN).
--            Pour tester une autre date, changer '2026-12-09'.
-- -----------------------------------------------------
SELECT t.id,
       t.nom AS tracteur,
       t.recette_minimum
FROM tracteur t
WHERE t.id NOT IN (SELECT p.tracteur_id
                   FROM panne p
                   WHERE '2026-12-09' BETWEEN p.date_debut AND p.date_fin)
ORDER BY t.nom;

-- =====================================================
-- Étape 4 : salaire des chauffeurs
-- =====================================================

-- -----------------------------------------------------
-- Demande 5) Salaire journalier de chaque chauffeur
--   recette journalière = total des recettes du tracteur pour la journée
--   si recette journalière >= recette minimum du tracteur : taux_haut (20 %)
--   sinon : taux_bas (6 %)
--   Le taux utilisé est celui en vigueur ce jour-là : la ligne de
--   parametre_salaire dont la date d'effet est la plus récente
--   parmi celles qui sont <= au jour (c'est le rôle du MAX).
-- -----------------------------------------------------
SELECT a.date_jour,
       c.nom                AS chauffeur,
       t.nom                AS tracteur,
       SUM(i.recette)       AS recette_jour,
       t.recette_minimum,
       CASE WHEN SUM(i.recette) >= t.recette_minimum
            THEN p.taux_haut ELSE p.taux_bas END AS taux_applique,
       SUM(i.recette) *
       CASE WHEN SUM(i.recette) >= t.recette_minimum
            THEN p.taux_haut ELSE p.taux_bas END / 100 AS salaire
FROM affectation a
JOIN tracteur     t ON t.id = a.tracteur_id
JOIN chauffeur    c ON c.id = a.chauffeur_id
JOIN intervention i ON i.affectation_id = a.id
JOIN parametre_salaire p
     ON p.date_effet = (SELECT MAX(ps.date_effet)
                        FROM parametre_salaire ps
                        WHERE ps.date_effet <= a.date_jour)
GROUP BY a.id, a.date_jour, c.nom, t.nom, t.recette_minimum, p.taux_haut, p.taux_bas
ORDER BY a.date_jour, c.nom;

-- -----------------------------------------------------
-- Modification des pourcentages : on AJOUTE une ligne, on ne modifie jamais l'ancienne.
-- Test (à exécuter à la main, puis relancer la requête ci-dessus) :
--   INSERT INTO parametre_salaire (date_effet, taux_haut, taux_bas)
--   VALUES ('2026-12-09', 25, 8);
-- Les salaires du 08/12 (avant la date d'effet) ne doivent pas changer.
-- -----------------------------------------------------