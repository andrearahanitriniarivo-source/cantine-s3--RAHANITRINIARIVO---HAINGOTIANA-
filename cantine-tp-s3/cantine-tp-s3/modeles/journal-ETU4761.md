# Journal de travail : ETU4761

- **Nom et prénom** : RAHANITRINIARIVO Valiha Andréa
- **Numéro d'étudiant** : ETU4761
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/andrearahanitriniarivo-source/cantine-s3--RAHANITRINIARIVO---HAINGOTIANA-
- **Binôme** : HAINGOTIANA Stéphanie (ETU4626)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T3 : R3 (délai minimal de 2 jours) et R4 (disponibilité vérifiée jour par jour, maximum 120 couverts) | À compléter après le commit T3 | N1-15 à N1-24 : les dix cas réussissent ; un refus ne crée aucune réservation | Relecture personnelle par ETU4626 à effectuer et à noter ici |

## Difficultés rencontrées

- **Écart signé.** Pour distinguer une date passée d'une date future, le délai utilise `diff()->format('%r%a')`. Le signe permet de refuser le jour même, le lendemain et toute date antérieure.
- **Disponibilité par jour.** Une période entière ne peut pas être contrôlée avec un seul total. Le code parcourt chaque date de la période et refuse toute la demande dès qu'un jour dépasserait 120 couverts.
- **Réservations annulées.** La requête contient `statut = 'confirmee'`. Le cas N1-22 confirme que les 50 couverts de la réservation annulée ne sont pas additionnés.
- **Hash de T3.** Il faudra remplacer la mention « À compléter » par les sept premiers caractères du hash après le commit T3.

## Apprentissages

J'ai appris à parcourir une période avec un objet `DateTimeImmutable` sans modifier la date de départ. J'ai aussi compris qu'une réservation existante occupe des places un jour donné lorsque sa date de début est antérieure ou égale à ce jour et sa date de fin postérieure ou égale à ce jour. Le filtre sur le statut est indispensable pour libérer les places d'une réservation annulée.
