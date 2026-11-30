<?php
declare(strict_types=1);
require __DIR__ . '/lib.php';

// Réinitialisation de la partie (animateur) : index.php?reset=1
if (($_GET['reset'] ?? '') === '1') {
    modifierEtat(fn (array $etat) => etatParDefaut());
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRONOS a pris le contrôle - Le geste interdit</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <canvas id="pluie" aria-hidden="true"></canvas>
    <div class="scanlines" aria-hidden="true"></div>

    <main class="terminal" id="terminal">

        <header class="barre-titre">
            <span class="points"><i></i><i></i><i></i></span>
            <span class="chemin">KRONOS://lycee/root</span>
            <span class="etat-lien" id="etatLien">● LIEN</span>
        </header>

        <div class="contenu">
            <p class="alerte" id="alerte">⚠ ÉTABLISSEMENT PIRATÉ PAR L'IA KRONOS ⚠</p>

            <h1 class="glitch" data-text="Le geste interdit">Le geste interdit</h1>

            <p class="progression" id="progression">CONNEXION...</p>

            <div class="barre-progression" aria-hidden="true">
                <div id="remplissage"></div>
            </div>

            <section>
                <h2 id="titreEnigme">Chargement...</h2>

                <p id="messageIA" class="message-ia"></p>

                <p id="indice" class="indice" hidden></p>

                <!-- Simulation : le curseur remplace le capteur de distance -->
                <div id="commandes">
                    <label for="distance">
                        Distance simulée :
                        <strong id="valeurDistance">30 cm</strong>
                    </label>
                    <input type="range" id="distance" min="0" max="60" value="30" step="1">
                    <p class="consigne">Ajustez le curseur, puis validez votre geste.</p>
                    <button id="valider" type="button">Valider le geste</button>
                </div>

                <div class="essais" id="essais" aria-label="Essais restants"></div>

                <p id="resultat" role="status" aria-live="polite">En attente de ton geste...</p>

                <div id="zoneCode" class="zone-code" hidden>
                    <p>CODE SECRET RESTAURÉ</p>
                    <strong id="codeFinal">----</strong>
                </div>
            </section>

            <footer class="pied">
                <a href="index.php?reset=1" class="lien-reset">⟲ Réinitialiser (animateur)</a>
            </footer>
        </div>
    </main>

    <noscript><p style="color:#ff2a4d;text-align:center">JavaScript est nécessaire pour affronter KRONOS.</p></noscript>
</body>
</html>
