<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;

// Anomalie A : la 1re fois, « Santé » mène à la salle Espace
if ($id === 1 && empty($_SESSION['redir_sante'])) {
  $_SESSION['redir_sante'] = true;
  header('Location: salle.php?id=3&redirige=1');
  exit;
}

// Anomalie B : « Espace » mène à une page piratée (à chaque clic)
if ($id === 3 && !isset($_GET['redirige']) && !isset($_GET['ok'])) {
  header('Location: hacker.php');
  exit;
}

require 'includes/header.php';
$ids = array_keys($salles);
$pos = array_search($id, $ids, true);
?>

<?php if ($id === 0 && !empty($_SESSION['parfait'])): ?>
  <section class="salle salle0">
    <div class="an-geant" aria-hidden="true">0</div>
    <p class="badge">Salle 0</p>
    <h2><span class="grad">L'œuvre humaine</span></h2>
    <p class="lead">Aucun texte de cette salle n'a été généré. Chaque incohérence de ce musée a été placée à la main, une par une, par des humains : l'équipe <strong>Les Hiboux du Code</strong>, pendant la Nuit de l'Info 2026.</p>
    <p class="lead">Une IA produit vite. Mais c'est vous qui avez remarqué que quelque chose clochait.</p>
    <p class="tampon">Certifié humain ✔</p>
    <div class="pager"><a class="btn" href="index.php">Retour au hall</a></div>
  </section>

<?php elseif (isset($salles[$id])): $s = $salles[$id]; ?>
  <section class="salle">
    <div class="an-geant" aria-hidden="true"><?= $s["annee"] ?></div>
    <p class="badge">Salle <?= $id ?></p>
    <h2><span class="grad"><?= htmlspecialchars($s["titre"]) ?></span></h2>

    <?php if (isset($_GET['redirige'])): ?>
      <p class="notice">Vous cherchiez la salle Santé ? Le plan du musée affirme pourtant que vous êtes au bon endroit.</p>
    <?php endif; ?>

    <div class="guide-box">
      <span class="avatar"><?= htmlspecialchars(mb_substr($s["guide"], 0, 1)) ?></span>
      <div>
        <strong><?= htmlspecialchars($s["guide"]) ?></strong>
        <small>Guide de la salle</small>
      </div>
    </div>

    <p class="lead"><?= htmlspecialchars($s["texte"]) ?></p>

    <?php if (!empty($s["image"]) && file_exists(__DIR__ . '/' . $s["image"])): ?>
      <figure class="photo">
        <img src="<?= htmlspecialchars($s["image"]) ?>" alt="<?= htmlspecialchars($s["legende"]) ?>" loading="lazy">
        <figcaption><?= htmlspecialchars($s["legende"]) ?> <small><?= htmlspecialchars($s["credit"]) ?></small></figcaption>
      </figure>
    <?php endif; ?>

    <ol class="timeline">
      <?php foreach ($s["faits"] as $k => $f): ?>
        <li style="--k: <?= $k ?>"><?= htmlspecialchars($f) ?></li>
      <?php endforeach; ?>
    </ol>

    <?php if ($s["citation"] !== ""): ?>
      <blockquote><?= htmlspecialchars($s["citation"]) ?></blockquote>
    <?php endif; ?>

    <p class="tampon"><?= $niveau >= 2 ? 'Correction en cours…' : 'Certifié par ARCHIVE-9 ✔' ?></p>
    <p class="secret"><?= htmlspecialchars($secrets[$id] ?? '') ?></p>

    <div class="pager">
      <?php if ($pos > 0): ?>
        <a class="btn" href="salle.php?id=<?= $ids[$pos - 1] ?>">← Salle précédente</a>
      <?php endif; ?>
      <?php if ($pos < count($ids) - 1): ?>
        <a class="btn" href="salle.php?id=<?= $ids[$pos + 1] ?>">Salle suivante →</a>
      <?php endif; ?>
    </div>
  </section>

<?php else: ?>
  <section class="salle">
    <p class="badge">Erreur</p>
    <h2><span class="grad">Salle introuvable</span></h2>
    <p>Cette salle n'existe pas.</p>
    <a class="btn" href="index.php">Retour au hall</a>
  </section>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
