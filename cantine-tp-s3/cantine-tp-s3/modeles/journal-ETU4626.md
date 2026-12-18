# Journal de travail : ETU4626

- **Nom et prénom** : HAINGOTIANA STEPHANIE
- **Numéro d'étudiant** : ETU4626
- **Rôle dans le binôme** : B
- **Dépôt** :(https://github.com/andrearahanitriniarivo-source/cantine-s3--RAHANITRINIARIVO---HAINGOTIANA)
- **Binôme** : RAHANITRINIARIVO Valiha Andréa(ETU4761)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Relecture de T1 d'ETU4761 : route `POST /reserver`, lecture du formulaire, enregistrement avec montant 0 et message de succès ou d'erreur | 4e33e57 | N1-09 et N1-17 : la réservation acceptée apparaît dans la liste avec le montant 0, le statut `confirmee` et la date de réservation `2026-03-02` | Relu par HAINGOTIANA Stephanie (ETU4626) : la date du jour vient bien du champ `date_jour` et non de l'horloge du serveur. La requête d'insertion est préparée. |
| 2026-12-18 | Relecture de T2 d'ETU4761 : R1 (nom, couverts, menu) et R2 (format, existence, ordre et durée des dates) | cd32c6a| N1-01 à N1-14 : les 12 demandes invalides sont refusées par R1 ou R2 sans insertion ; N1-09 et N1-14 sont acceptées | Relu par  moi meme : les contrôles suivent bien l'ordre R1 puis R2. Le cas N1-11 confirme que `2026-02-30` est refusé. |
| 2026-12-18 | T4 : vérification du niveau 1 et participation aux réponses de réflexion dans `NOTES.md` | À compléter après le commit T4 | N1-01 à N1-24 : les 24 cas réussissent sur une base recréée avant chaque essai | Tests techniques terminés ; la relecture personnelle avec ETU4761 reste à confirmer avant la livraison |

## Difficultés rencontrées

- **Validation des couverts.** Une conversion directe avec `(int)` aurait transformé certaines mauvaises saisies au lieu de les refuser. Une expression régulière vérifie d'abord que le texte contient uniquement des chiffres, puis le code contrôle la limite de 1 à 50.
- **Date inexistante.** `DateTimeImmutable::createFromFormat` peut corriger automatiquement une date comme `2026-02-30`. La solution consiste à vérifier les avertissements puis à reformater la date et à la comparer au texte reçu.
- **Durée inclusive.** `diff()` donne le nombre de jours entre les deux dates sans compter les deux extrémités. Il faut ajouter 1 : du 27 avril au 1er mai donne ainsi exactement 5 jours.
- **Indépendance des tests.** Chaque cas de T4 devait repartir des 10 réservations de démonstration. La base a donc été recréée avant chaque essai pour qu'une réservation acceptée ne modifie pas le résultat du cas suivant.

## Apprentissages

J'ai compris qu'une route Flight lit les champs avec `Flight::request()->data->getData()` puis réaffiche la vue avec `Flight::render`. Une requête préparée permet d'envoyer séparément le SQL et les valeurs du formulaire. Pour T2, j'ai appris à valider le texte avant de le convertir, à vérifier qu'une date existe vraiment et à calculer une durée en comptant le premier et le dernier jour. L'ordre fixe R1 puis R2 garantit qu'une seule erreur, toujours prévisible, est affichée.
