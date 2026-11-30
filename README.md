# Escape game : le geste interdit (version simulation)

Thème : l'IA **KRONOS** a piraté le lycée. Il faut briser 5 verrous en réglant le curseur de distance sur la bonne valeur (le curseur remplace pour l'instant le capteur).

## Fichiers
| Fichier | Rôle |
|---|---|
| `lib.php` | Configuration (essais, code final, curseur) et **toutes les énigmes** |
| `verifier.php` | Reçoit la distance du curseur et la valide |
| `etat.php` | Renvoie l'état du jeu à la page (sans les réponses) |
| `index.php` | La page du jeu (`?reset=1` remet la partie à zéro) |
| `style.css`, `script.js` | Design et comportement de la page |

## Réponses (pour l'animateur)
1. Une douzaine → **12 cm**
2. 7 jours × 5 côtés → **35 cm**
3. Heures d'une journée → **24 cm**
4. 2 puissance 5 → **32 cm**
5. 7 au carré → **49 cm**

Code final affiché : **4827** (modifiable dans `lib.php`).

## Lancer
```
php -S 0.0.0.0:8000
```
Puis ouvrir http://localhost:8000.

La partie est enregistrée dans `data/etat.json` (un seul poste de jeu à la fois).
