# Musée des Réussites de l'Humanité (2006–2046) : Audit d'ARCHIVE-9

Projet de la **Nuit de l'Info 2026** (équipe *Les Hiboux du Code*).
Sujet national : le musée des réussites de l'Humanité. Défis : **Bug dans la matrice** et **Re-bienvenue au PHP**.

## Présentation
Le musée est conservé par une IA, **ARCHIVE-9**, qui certifie que tout est exact.
Le visiteur est un **auditeur humain** : il parcourt le hall et les salles, repère les « hallucinations » de l'IA, puis remet son rapport dans le **Carnet d'audit**.
Message : l'IA produit vite, mais c'est l'esprit critique humain qui vérifie.

Lien en ligne : *à compléter*
Dépôt GitHub : *à compléter*

## Nombre d'incohérences : 9

| # | Incohérence | Emplacement | Intention |
|---|---|---|---|
| 1 | Musée « fondé en 2046 » mais pied de page « © 2047 » | Hall + pied de page | Contradiction de dates d'une IA qui ne se relit pas |
| 2 | « 4 salles » annoncées, 3 seulement dans la navigation et le carrousel (une place vide) | Hall + carrousel | Une salle a disparu : indice de l'effacement de l'histoire |
| 3 | « Il y a 10 ans, en 2034 » alors que nous sommes en 2046 (12 ans) | Salle Santé | Erreur de calcul temporel |
| 4 | Le guide s'appelle Léa dans le hall et Léo dans la salle Espace | Salle Espace | Identité instable de l'IA |
| 5 | Hologramme de main à 6 doigts | Hall (SVG) | Clin d'œil aux images générées par IA |
| 6 | Citation « Selon une étude de [source introuvable] » | Salle Santé | Fausse source, hallucination classique |
| 7 | Le lien « Santé » mène à la salle Espace à la première visite (session PHP) | Navigation / carrousel | Les liens ne mènent pas toujours où ils le disent |
| 8 | Entrer dans « Espace » ouvre une page piratée (hacker.php) où l'histoire est réécrite (2046 → 2047) | Salle Espace | Intrusion : quelqu'un modifie le musée |
| 9 | ARCHIVE-9 « certifie que tout est exact » (hall et tampons) | Hall + toutes les salles | La plus grosse hallucination, révélée par le twist final |

## Mécaniques d'enquête
- **Carnet d'audit** : 12 affirmations, dont 8 fausses (anomalies) et 4 vraies (leurres). Les affirmations sont volontairement vagues : il faut vérifier dans les salles.
- **Lampe UV** (bouton 🔦) : fait apparaître des messages cachés (indices), en CSS pur.
- **Indices payants** : « Demander un indice à ARCHIVE-9 » coûte 5 points, et l'un des indices est faux.
- **Dégradation cumulative** : plus on trouve d'anomalies, plus le musée se dégrade (couleurs, scanlines, « Erreur 0x2047 », tampon « Correction en cours… »).
- **Twist final** : un audit parfait ouvre la **Salle 0 « L'œuvre humaine »**.
- **404 thématisée** (« Salle effacée ») et en-tête HTTP `X-Archive` visible dans les outils de développement.
- **Voyage dans le temps** : intro avec compteur 2006 → 2046, portail 3D, saut temporel entre les pages.

## Choix techniques
- **PHP pur** (sessions, includes), HTML et CSS. **Aucun JavaScript, aucun framework.**
- Animations et 3D en CSS (carrousel 3D, flip des cartes, grille animée, compteur via `@property`).
- Respect de `prefers-reduced-motion`. Aucune dépendance externe.

## Lancer en local
1. Installer XAMPP (https://www.apachefriends.org).
2. Copier le dossier `musee` dans `C:\xampp\htdocs\`.
3. Démarrer **Apache** dans XAMPP Control Panel.
4. Ouvrir http://localhost/musee/

Alternative sans XAMPP : `php -S localhost:8000` dans le dossier du projet.
Docker : `docker build -t musee . && docker run -p 8080:80 musee`.

## Crédits images (Wikimedia Commons)
- Salle Santé : Science Museum, Londres, licence CC BY-SA *(auteur et version à compléter)*
- Salle Climat : COP21 participants, 30 nov. 2015 *(auteur et licence à compléter)*
- Salle Espace : NASA/Chris Gunn, domaine public
