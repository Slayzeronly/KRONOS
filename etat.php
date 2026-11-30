<?php
declare(strict_types=1);
require __DIR__ . '/lib.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// Lecture seule : le navigateur interroge cette page toutes les ~1,2 s.
$etat = modifierEtat(fn (array $e) => $e);
echo json_encode(etatPublic($etat));
