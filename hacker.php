<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
header('Refresh: 14; url=salle.php?id=3&ok=1');
$chars = 'アイウエオカキクケコ01ABCDEF2046#$%';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ACCÈS NON AUTORISÉ</title>
  <link rel="stylesheet" href="css/hacker.css">
</head>
<body>
<div class="pluie" aria-hidden="true">
  <?php for ($c = 0; $c < 28; $c++): ?>
    <span style="--x: <?= $c * 3.6 ?>%; --d: <?= rand(30, 90) / 10 ?>s; --t: -<?= rand(0, 80) / 10 ?>s">
      <?php for ($r = 0; $r < 30; $r++) { echo mb_substr($chars, rand(0, mb_strlen($chars) - 1), 1), '<br>'; } ?>
    </span>
  <?php endfor; ?>
</div>

<main class="terminal">
  <h1 class="alerte">⚠ ACCÈS NON AUTORISÉ</h1>
  <p class="ligne l1">&gt; connexion à la salle 3 …</p>
  <p class="ligne l2">&gt; intrusion détectée : archive_espace.db</p>
  <p class="ligne l3">&gt; ARCHIVE-9 : « tout est sous contrôle »</p>
  <p class="ligne l4">&gt; ARCHIVE-9 : « je n'ai rien vu »</p>
  <p class="ligne l5 rouge">&gt; SALLE 3 : 2046 → 2047 … données modifiées</p>
  <p class="ligne l6">&gt; retour au parcours dans 14 secondes …</p>
  <a class="btn" href="salle.php?id=3&ok=1">Continuer vers la salle Espace</a>
  <p class="secret-hack">Quelqu'un réécrit l'histoire du musée. Gardez cette page en mémoire.</p>
</main>
<!-- trace : accès non autorisé depuis le poste ARCHIVE-9 -->
</body>
</html>
