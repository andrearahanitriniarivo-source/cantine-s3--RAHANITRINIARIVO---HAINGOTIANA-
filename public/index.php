<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

/** Affiche la page unique avec les données les plus récentes de la base. */
$afficherAccueil = static function (
    ?string $message = null,
    string $type = 'succes',
    array $saisie = [],
    string $dateJour = '2026-03-02'
): void {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
};

/** Retourne une date seulement si elle existe et respecte exactement AAAA-MM-JJ. */
$lireDate = static function (string $texte): ?DateTimeImmutable {
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
    $erreurs = DateTimeImmutable::getLastErrors();

    if ($date === false || ($erreurs !== false && ($erreurs['warning_count'] > 0 || $erreurs['error_count'] > 0))) {
        return null;
    }

    return $date->format('Y-m-d') === $texte ? $date : null;
};

Flight::route('GET /', function () use ($afficherAccueil) {
    $afficherAccueil();
});

// T1 et T2 : lecture, validations R1-R2, puis enregistrement.
Flight::route('POST /reserver', function () use ($afficherAccueil, $lireDate) {
    $donnees = Flight::request()->data->getData();
    $texte = static fn (string $cle): string => isset($donnees[$cle]) && is_scalar($donnees[$cle])
        ? (string) $donnees[$cle]
        : '';

    $saisie = [
        'client' => $texte('client'),
        'menu' => $texte('menu'),
        'couverts' => $texte('couverts'),
        'date_debut' => $texte('date_debut'),
        'date_fin' => $texte('date_fin'),
    ];
    $dateJour = $texte('date_jour');
    $client = trim($saisie['client']);
    $menu = $saisie['menu'];
    $couvertsTexte = $saisie['couverts'];

    // R1 : nom, nombre de couverts et menu.
    if ($client === '' || mb_strlen($client) > 40) {
        $afficherAccueil('R1 : le nom du client doit contenir entre 1 et 40 caractères.', 'erreur', $saisie, $dateJour);
        return;
    }

    if (preg_match('/^[0-9]+$/D', $couvertsTexte) !== 1) {
        $afficherAccueil('R1 : le nombre de couverts doit être un entier de 1 à 50.', 'erreur', $saisie, $dateJour);
        return;
    }

    $couverts = (int) $couvertsTexte;
    if ($couverts < 1 || $couverts > 50) {
        $afficherAccueil('R1 : le nombre de couverts doit être un entier de 1 à 50.', 'erreur', $saisie, $dateJour);
        return;
    }

    try {
        $pdo = Database::connexion();

        $requeteMenu = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $requeteMenu->execute([':code' => $menu]);
        if ((int) $requeteMenu->fetchColumn() !== 1) {
            $afficherAccueil('R1 : le menu choisi est inconnu.', 'erreur', $saisie, $dateJour);
            return;
        }

        // R2 : dates réelles, ordre chronologique et durée maximale de cinq jours.
        $dateDebut = $lireDate($saisie['date_debut']);
        $dateFin = $lireDate($saisie['date_fin']);
        if ($dateDebut === null || $dateFin === null) {
            $afficherAccueil('R2 : les dates doivent exister et respecter le format AAAA-MM-JJ.', 'erreur', $saisie, $dateJour);
            return;
        }

        $duree = (int) $dateDebut->diff($dateFin)->format('%r%a') + 1;
        if ($duree < 1 || $duree > 5) {
            $afficherAccueil('R2 : la fin ne peut pas précéder le début et la durée maximale est de 5 jours.', 'erreur', $saisie, $dateJour);
            return;
        }

        $insertion = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES
                (:client, :menu, :couverts, :date_debut, :date_fin, 0, 'confirmee', :date_reservation)"
        );
        $insertion->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => $couverts,
            ':date_debut' => $dateDebut->format('Y-m-d'),
            ':date_fin' => $dateFin->format('Y-m-d'),
            ':date_reservation' => $dateJour,
        ]);
    } catch (Throwable) {
        $afficherAccueil("Erreur : la réservation n'a pas pu être enregistrée.", 'erreur', $saisie, $dateJour);
        return;
    }

    $afficherAccueil('Réservation enregistrée avec succès.', 'succes', [], $dateJour);
});

Flight::start();
