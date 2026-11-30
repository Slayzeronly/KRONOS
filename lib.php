<?php
declare(strict_types=1);

/* CONFIGURATION DU JEU (version simulation : le curseur de la page remplace le capteur) */
const DISTANCE_MAX = 60;   // valeur maximale du curseur (cm)
const MAX_ESSAIS   = 3;
const CODE_FINAL   = '4827';

/* Les énigmes. Les réponses ne sont JAMAIS envoyées au navigateur. */
function enigmes(): array
{
    return [
        1 => [
            'titre'       => 'Le Souffle de la Machine',
            'instruction' => "KRONOS : « Humain... mes ventilateurs soufflent au rythme d'une douzaine de battements. Place ta main à ce nombre exact de centimètres du capteur. »",
            'indice'      => 'Une douzaine, comme les œufs dans une boîte.',
            'distance'    => 12,
        ],
        2 => [
            'titre'       => 'Le Pare-feu des Semaines',
            'instruction' => "KRONOS : « Mon pare-feu compte les jours d'une semaine, répétés autant de fois qu'un pentagone a de côtés. Multiplie, et présente ta main à cette distance. »",
            'indice'      => 'Une semaine : 7 jours. Un pentagone : 5 côtés.',
            'distance'    => 35, // 7 x 5
        ],
        3 => [
            'titre'       => 'La Salle des Serveurs',
            'instruction' => "KRONOS : « J'ai effacé chaque heure d'une journée entière dans la salle des serveurs. Combien d'heures a une journée ? Autant de centimètres. »",
            'indice'      => 'Matin, midi, soir, nuit... jusqu\'à minuit.',
            'distance'    => 24,
        ],
        4 => [
            'titre'       => 'Le Langage Binaire',
            'instruction' => "KRONOS : « Je ne parle qu'avec deux chiffres : 0 et 1. Élève mon 2 préféré à la puissance 5, soit 2 × 2 × 2 × 2 × 2. Ce sera ta distance. »",
            'indice'      => '2, 4, 8, 16... continue.',
            'distance'    => 32,
        ],
        5 => [
            'titre'       => 'Le Dernier Rempart',
            'instruction' => "KRONOS : « Incroyable, tu es encore là... Mon chiffre porte-bonheur est 7. Élève-le au carré : 7 × 7. Ne dépasse pas la limite du curseur, ou le système implose ! »",
            'indice'      => '7 fois 7. Un peu moins que 50.',
            'distance'    => 49,
        ],
    ];
}

function etatParDefaut(): array
{
    return [
        'etape'   => 1,
        'essais'  => 0,
        'message' => ['id' => 0, 'texte' => '', 'type' => ''],
    ];
}

/* Lit, modifie et réécrit l'état du jeu (fichier data/etat.json) avec verrou. */
function modifierEtat(callable $fn): array
{
    $dossier = __DIR__ . '/data';
    if (!is_dir($dossier)) {
        mkdir($dossier, 0775, true);
        file_put_contents($dossier . '/.htaccess', "Require all denied\n");
    }

    $f = fopen($dossier . '/etat.json', 'c+');
    flock($f, LOCK_EX);

    $etat = json_decode((string) stream_get_contents($f), true);
    if (!is_array($etat)) {
        $etat = etatParDefaut();
    }

    $etat = $fn($etat);

    ftruncate($f, 0);
    rewind($f);
    fwrite($f, json_encode($etat));
    fflush($f);
    flock($f, LOCK_UN);
    fclose($f);

    return $etat;
}

function avecMessage(array $etat, string $texte, string $type): array
{
    $etat['message'] = [
        'id'    => $etat['message']['id'] + 1,
        'texte' => $texte,
        'type'  => $type,
    ];
    return $etat;
}

/* Ce que le navigateur a le droit de voir (jamais les réponses). */
function etatPublic(array $etat): array
{
    $enigmes  = enigmes();
    $total    = count($enigmes);
    $termine  = $etat['etape'] > $total;
    $courante = $enigmes[min($etat['etape'], $total)];

    return [
        'etape'           => min($etat['etape'], $total),
        'total'           => $total,
        'termine'         => $termine,
        'titre'           => $courante['titre'],
        'instruction'     => $courante['instruction'],
        'indice'          => (!$termine && $etat['essais'] >= 2) ? $courante['indice'] : null,
        'essais_restants' => MAX_ESSAIS - $etat['essais'],
        'max_essais'      => MAX_ESSAIS,
        'distance_max'    => DISTANCE_MAX,
        'message'         => $etat['message'],
        'code'            => $termine ? CODE_FINAL : null,
    ];
}
