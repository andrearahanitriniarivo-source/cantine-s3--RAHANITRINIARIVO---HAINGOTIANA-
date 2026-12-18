# Journal de travail : ETU4626

- **Nom et prénom** : HAINGOTIANA STEPHANIE
- **Numéro d'étudiant** : ETU4626
- **Rôle dans le binôme** : B
- **Dépôt** :(https://github.com/andrearahanitriniarivo-source/cantine-s3--RAHANITRINIARIVO---HAINGOTIANA)
- **Binôme** : RAHANITRINIARIVO Valiha Andréa(ETU4761)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Relecture de T1 d'ETU4761 : route `POST /reserver`, lecture du formulaire, enregistrement avec montant 0 et message de succès ou d'erreur | À compléter après le commit T1 | N1-09 et N1-17 : la réservation acceptée apparaît dans la liste avec le montant 0, le statut `confirmee` et la date de réservation `2026-03-02` | Relu par HAINGOTIANA Stephanie (ETU4626) : la date du jour vient bien du champ `date_jour` et non de l'horloge du serveur. La requête d'insertion est préparée. |

## Difficultés rencontrées

- **Hash du commit indisponible.** Le dossier n'est pas encore initialisé comme dépôt Git. Il faudra remplacer la mention « À compléter » par les sept premiers caractères du hash après le commit T1.
- **Séparation des tâches.** Le premier code contenait déjà les validations R1 à R4. Pour respecter la progression demandée, T1 a été limitée à la lecture du formulaire, à l'insertion et au message. Les validations seront ajoutées pendant T2 et T3.
- **Date du jour.** Il ne fallait pas utiliser `date()` ou l'horloge du serveur. La valeur enregistrée dans `date_reservation` vient du champ `date_jour`, ce qui permet de reproduire les jeux d'essai avec `2026-03-02`.

## Apprentissages

J'ai compris qu'une route Flight lit les champs avec `Flight::request()->data->getData()` puis réaffiche la vue avec `Flight::render`. Une requête préparée permet d'envoyer séparément le SQL et les valeurs du formulaire. J'ai aussi appris qu'un test ne doit pas vérifier seulement le message affiché : il faut contrôler dans SQLite que le montant vaut 0, que le statut est `confirmee` et que la date reçue a bien été enregistrée.
