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

Flight::route('GET /', function () use ($afficherAccueil) {
    $afficherAccueil();
});

// T1 : lecture du formulaire et enregistrement d'une réservation.
// Les validations R1 à R4 seront ajoutées dans les tâches T2 et T3.
Flight::route('POST /reserver', function () use ($afficherAccueil) {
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

    try {
        $pdo = Database::connexion();
        $insertion = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES
                (:client, :menu, :couverts, :date_debut, :date_fin, 0, 'confirmee', :date_reservation)"
        );
        $insertion->execute([
            ':client' => trim($saisie['client']),
            ':menu' => $saisie['menu'],
            ':couverts' => (int) $saisie['couverts'],
            ':date_debut' => $saisie['date_debut'],
            ':date_fin' => $saisie['date_fin'],
            ':date_reservation' => $dateJour,
        ]);
    } catch (Throwable) {
        $afficherAccueil("Erreur : la réservation n'a pas pu être enregistrée.", 'erreur', $saisie, $dateJour);
        return;
    }

    $afficherAccueil('Réservation enregistrée avec succès.', 'succes', [], $dateJour);
});

Flight::start();
