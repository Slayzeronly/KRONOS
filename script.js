const $ = (id) => document.getElementById(id);

const terminal = $("terminal");
const curseur = $("distance");
const valeurDistance = $("valeurDistance");
const bouton = $("valider");
const resultat = $("resultat");
const titre = $("titreEnigme");
const messageIA = $("messageIA");
const indice = $("indice");
const progression = $("progression");
const remplissage = $("remplissage");
const commandes = $("commandes");
const essais = $("essais");
const zoneCode = $("zoneCode");
const codeFinal = $("codeFinal");
const alerte = $("alerte");
const etatLien = $("etatLien");

let cleEnigme = null;
let codeAffiche = false;
let minuteurFrappe = null;

function taper(element, texte) {
    clearInterval(minuteurFrappe);
    element.textContent = "";
    element.classList.add("curseur");
    let i = 0;
    minuteurFrappe = setInterval(() => {
        element.textContent = texte.slice(0, ++i);
        if (i >= texte.length) {
            clearInterval(minuteurFrappe);
            element.classList.remove("curseur");
        }
    }, 18);
}

function afficherMessage(msg) {
    if (!msg || !msg.texte) return;
    resultat.className = msg.type || "";
    resultat.textContent = msg.texte;

    if (msg.type === "erreur" || msg.type === "reset") {
        terminal.classList.remove("secousse");
        void terminal.offsetWidth;
        terminal.classList.add("secousse");
    }
}

function reveler(code) {
    if (codeAffiche) return;
    codeAffiche = true;
    zoneCode.hidden = false;

    let tours = 0;
    const m = setInterval(() => {
        tours++;
        codeFinal.textContent = code
            .split("")
            .map((c, i) => (tours > 8 + i * 6 ? c : Math.floor(Math.random() * 10)))
            .join("");
        if (tours > 8 + code.length * 6) clearInterval(m);
    }, 60);
}

function rendre(s, forcerFrappe = false) {
    progression.textContent = s.termine
        ? "ACCÈS RESTAURÉ"
        : "VERROU " + s.etape + " / " + s.total;
    remplissage.style.width = ((s.termine ? s.total : s.etape - 1) / s.total) * 100 + "%";
    document.body.classList.toggle("libre-barre", s.termine);

    const cle = s.termine ? "fin" : s.etape;
    if (cle !== cleEnigme || forcerFrappe) {
        cleEnigme = cle;
        if (s.termine) {
            titre.textContent = "Système libéré";
            taper(messageIA, "Félicitations ! KRONOS est vaincue. Le lycée est de nouveau sous ton contrôle.");
        } else {
            titre.textContent = s.titre;
            taper(messageIA, s.instruction);
        }
    }

    indice.hidden = !s.indice;
    if (s.indice) indice.textContent = "💡 Signal intercepté : " + s.indice;

    essais.innerHTML = "";
    for (let i = 0; i < s.max_essais; i++) {
        const pip = document.createElement("span");
        pip.className = "pip" + (i >= s.essais_restants ? " perdu" : "");
        essais.appendChild(pip);
    }
    essais.hidden = s.termine;

    commandes.hidden = s.termine;
    curseur.max = s.distance_max;

    terminal.classList.toggle("victoire", s.termine);
    alerte.classList.toggle("libre", s.termine);
    alerte.textContent = s.termine
        ? "✔ SYSTÈME LIBÉRÉ ✔"
        : "⚠ ÉTABLISSEMENT PIRATÉ PAR L'IA KRONOS ⚠";
    if (s.termine && s.code) reveler(s.code);
    if (!s.termine) {
        codeAffiche = false;
        zoneCode.hidden = true;
    }
}

async function lireEtat() {
    try {
        const r = await fetch("etat.php", { cache: "no-store" });
        rendre(await r.json());
    } catch (e) {
        etatLien.textContent = "● LIEN COUPÉ";
        etatLien.classList.add("coupe");
    }
}

curseur.addEventListener("input", () => {
    valeurDistance.textContent = curseur.value + " cm";
    resultat.className = "";
    resultat.textContent = "Prêt à vérifier votre geste.";
});

bouton.addEventListener("click", async () => {
    bouton.disabled = true;
    curseur.disabled = true;
    resultat.className = "";
    resultat.textContent = "KRONOS analyse votre geste...";

    try {
        const donnees = new URLSearchParams({ distance: curseur.value });
        const r = await fetch("verifier.php", { method: "POST", body: donnees });
        const data = await r.json();
        if (!r.ok) throw new Error(data.erreur || "Erreur serveur.");

        rendre(data, Boolean(data.reset));
        afficherMessage(data.message);

        if (data.succes || data.reset) {
            curseur.value = 30;
            valeurDistance.textContent = "30 cm";
        }
    } catch (e) {
        resultat.className = "erreur";
        resultat.textContent = "Impossible de joindre le serveur. Réessayez.";
        console.error(e);
    } finally {
        bouton.disabled = false;
        curseur.disabled = false;
    }
});

lireEtat();

(function pluie() {
    const canvas = $("pluie");
    const ctx = canvas.getContext("2d");
    const caracteres = "01<>/\\{}[]#$%KRONOS";
    const taille = 16;
    let colonnes, gouttes;

    function init() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        colonnes = Math.floor(canvas.width / taille);
        gouttes = Array.from({ length: colonnes }, () => Math.random() * -50);
    }

    function dessiner() {
        ctx.fillStyle = "rgba(5, 7, 10, 0.12)";
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.font = taille + "px monospace";

        gouttes.forEach((y, i) => {
            ctx.fillStyle = Math.random() > 0.93 ? "#ff2a4d" : "#7a1426";
            ctx.fillText(caracteres[Math.floor(Math.random() * caracteres.length)], i * taille, y * taille);
            gouttes[i] = y * taille > canvas.height && Math.random() > 0.975 ? 0 : y + 1;
        });
    }

    init();
    window.addEventListener("resize", init);
    setInterval(dessiner, 60);
})();