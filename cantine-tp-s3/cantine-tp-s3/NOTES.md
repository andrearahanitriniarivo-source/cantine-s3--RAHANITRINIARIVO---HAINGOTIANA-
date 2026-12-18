# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RAHANITRINIARIVO Valiha Andréa | ETU4761 | andrearahanitriniarivo-source |
| Étudiant B | HAINGOTIANA Stéphanie | ETU4626 | À renseigner |

Adresse du dépôt public : https://github.com/andrearahanitriniarivo-source/cantine-s3--RAHANITRINIARIVO---HAINGOTIANA-

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

- Les règles R1 à R4 se trouvent dans la route `POST /reserver` de `public/index.php`. Elles sont exécutées dans cet ordre et chaque refus fait immédiatement `return`, afin d'afficher seulement la première erreur et de ne rien enregistrer.
- Une fonction commune réaffiche l'accueil avec les réservations et les menus les plus récents. Les valeurs saisies sont conservées dans le formulaire après un refus.
- R1 valide le nom avant l'enregistrement, vérifie le texte des couverts avant de le convertir en entier et cherche le menu avec une requête préparée.
- R2 utilise `DateTimeImmutable::createFromFormat`, contrôle les avertissements et compare la date reformatée avec le texte reçu. La durée ajoute 1 au résultat de `diff()` pour compter le premier et le dernier jour.
- R3 calcule un écart signé entre `date_jour` et le premier repas. La date du jour vient toujours du formulaire et jamais de l'horloge du serveur.
- R4 parcourt chaque jour de la période. Une requête préparée additionne uniquement les couverts des réservations avec `statut = 'confirmee'` qui contiennent ce jour.
- L'insertion est exécutée seulement après les quatre contrôles, avec `montant = 0`, le statut `confirmee` et la date de réservation reçue dans le formulaire.
- Pour T4, la base a été recréée avant chaque jeu d'essai. Les cas N1-01 à N1-24 ont tous donné le résultat attendu et un refus a toujours laissé la base à 10 réservations.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur améliorent l'utilisation du formulaire, mais ils ne suffisent pas pour protéger les données. Ils peuvent être désactivés ou contournés avec une requête HTTP fabriquée. Le serveur doit donc vérifier lui-même toutes les valeurs avant l'enregistrement.
2. Cette règle est appliquée dans la requête de R4 avec `WHERE statut = 'confirmee'`. Sans ce filtre, les couverts d'une réservation annulée seraient encore comptés et Mme Hanta verrait certaines demandes refusées alors que ces places sont libres. Le cas N1-22 vérifie précisément ce comportement.
3. Un ordre fixe rend le résultat prévisible et permet de n'afficher qu'une seule erreur à la fois. Par exemple, un nom vide accompagné de la date inexistante `2026-02-30` viole R1 et R2, mais le message R1 s'affiche d'abord parce que l'ordre imposé est R1, R2, R3 puis R4.

### Niveau 2

1. 
2. 
3. 
