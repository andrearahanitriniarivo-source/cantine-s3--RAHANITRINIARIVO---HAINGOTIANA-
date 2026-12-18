# Journal IA : ETU4626

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : HAINGOTIANA Stéphanie
- **Numéro d'étudiant** : ETU4626

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Codex | Vérifier T2 et compléter le journal ETU4626 avec les modifications R1 et R2 | **Gardée après vérification.** Les explications sur les couverts, les dates inexistantes et la durée inclusive correspondent au code. | N1-01 à N1-14 réussissent ; comparaison avec `public/index.php` et `git log` | cd32c6a |
| 2 | 2026-12-18 | Codex | Effectuer T4 : exécuter tous les tests du niveau 1 et compléter `NOTES.md` | **Gardée après vérification.** Les réponses ont été comparées aux règles R1 à R4 et aux résultats des tests. | N1-01 à N1-24 réussissent sur une base recréée avant chaque cas | À compléter après le commit T4 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : le premier lancement des tests de T2 ne pouvait pas recréer la base à cause des permissions du dossier. Les deux cas acceptés échouaient alors que les refus semblaient réussir. Après avoir identifié le message `Read-only file system`, les tests ont été relancés avec une base réinitialisable et les 14 cas ont réussi.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : R2 vérifie qu'une date existe vraiment en contrôlant les avertissements et en comparant la date reformatée au texte reçu. La durée ajoute 1 pour compter les deux jours extrêmes.
