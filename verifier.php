<?php
declare(strict_types=1);
require __DIR__ . '/lib.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erreur' => 'Méthode non autorisée.']);
    exit;
}

if (!isset($_POST['distance']) || !is_numeric($_POST['distance'])) {
    http_response_code(400);
    echo json_encode(['erreur' => 'Aucune distance valide fournie.']);
    exit;
}

$distance = (int) round((float) $_POST['distance']);

$messagesSucces = [
    'VERROU BRISÉ. KRONOS perd le contrôle d\'un sous-système...',
    'ACCÈS ACCORDÉ. L\'IA hurle dans les haut-parleurs du lycée !',
    'Geste validé. Les lumières de l\'établissement clignotent : KRONOS faiblit.',
    'Bien joué. Une partie de ton code d\'accès est restaurée.',
];
$messagesEchec = [
    'Valeur rejetée. KRONOS ricane dans les enceintes.',
    'ERREUR. L\'IA verrouille un peu plus le système.',
    'Mauvais geste. Les portes du lycée restent scellées.',
];

$succes = null;
$resetEffectue = false;

$etat = modifierEtat(function (array $etat) use ($distance, $messagesSucces, $messagesEchec, &$succes, &$resetEffectue) {
    $enigmes = enigmes();
    $total   = count($enigmes);

    if ($etat['etape'] > $total) {
        return $etat;
    }

    $attendu = $enigmes[$etat['etape']]['distance'];

    if ($distance === $attendu) {
        $succes = true;
        $etat['etape']++;
        $etat['essais'] = 0;

        $texte = $etat['etape'] > $total
            ? 'DERNIER VERROU BRISÉ. KRONOS est neutralisée !'
            : $messagesSucces[array_rand($messagesSucces)];

        return avecMessage($etat, $texte, 'succes');
    }

    $succes = false;
    $etat['essais']++;

    if ($etat['essais'] >= MAX_ESSAIS) {
        $etat['etape']  = 1;
        $etat['essais'] = 0;
        $resetEffectue  = true;
        return avecMessage($etat, 'TROIS ERREURS FATALES. KRONOS a effacé ta progression : retour au premier verrou !', 'reset');
    }

    $restants = MAX_ESSAIS - $etat['essais'];
    return avecMessage(
        $etat,
        $messagesEchec[array_rand($messagesEchec)] . " Essais restants avant la purge : $restants.",
        'erreur'
    );
});

echo json_encode(['succes' => $succes, 'reset' => $resetEffectue] + etatPublic($etat));