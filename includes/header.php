<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
header('X-Archive: hallucination-detectee; auditeur-humain-requis');
require_once __DIR__ . '/../data/salles.php';
require_once __DIR__ . '/../data/secrets.php';
$page = basename($_SERVER['PHP_SELF']);
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
// Plus l'auditeur trouve d'anomalies, plus le musée se dégrade (0 à 3)
$niveau = min(3, intdiv((int)($_SESSION['bonnes'] ?? 0), 2));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php if (!empty($erreur404)): ?><base href="<?= htmlspecialchars($base) ?>"><?php endif; ?>
  <title>Musée des Réussites 2006-2046</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="niveau-<?= $niveau ?>">
<input type="checkbox" id="uv" class="uv-toggle" aria-label="Lampe UV">
<div class="uvfx" aria-hidden="true"></div>
<div class="stars" aria-hidden="true"></div>
<?php if ($page === 'index.php'): ?>
<div class="boot" aria-hidden="true">
  <p>ARCHIVE-9 · initialisation…</p>
  <p class="l2">Vérification des archives : <span>OK</span></p>
  <p class="l3">Certification : <span>100 %</span></p>
</div>
<?php endif; ?>
<header class="topbar">
  <a class="brand" href="index.php">Musée <span>2046</span></a>
  <nav>
    <a href="index.php" class="<?= $page === 'index.php' ? 'actif' : '' ?>">Hall</a>
    <?php foreach ($salles as $id => $s): ?>
      <a href="salle.php?id=<?= $id ?>"><?= htmlspecialchars($s["titre"]) ?></a>
    <?php endforeach; ?>
    <?php if (!empty($_SESSION['parfait'])): ?>
      <a href="salle.php?id=0">Salle 0</a>
    <?php endif; ?>
    <a href="carnet.php" class="<?= $page === 'carnet.php' ? 'actif' : '' ?>">Carnet d'audit</a>
    <label for="uv" class="uv-btn" title="Lampe UV">🔦 UV</label>
  </nav>
</header>
<main>
