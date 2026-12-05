<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'data/anomalies.php';

$indicesListe = [
  "Comptez les salles, puis comptez les doigts.",
  "Comparez l'année du hall et celle du pied de page.",
  "Je vous assure que tous les guides portent le même nom. Fiez-vous à moi.",
  "Allumez la lampe UV (🔦 en haut). Je ne l'ai pas vue venir.",
  "Faites le calcul : 2046 moins 2034. Et cherchez la source citée.",
  "Les liens mènent-ils toujours où ils le disent ? Essayez la salle Santé.",
  "Que se passe-t-il quand vous entrez dans la salle Espace ?",
];

$resultat = null;
$indiceAffiche = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['indice'])) {
  $n = (int) ($_SESSION['indices'] ?? 0);
  if ($n < count($indicesListe)) {
    $indiceAffiche = $indicesListe[$n];
    $_SESSION['indices'] = $n + 1;
  } else {
    $indiceAffiche = "Je n'ai plus d'indice. Je commence à douter de moi-même.";
  }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rapport'])) {
  $coches = isset($_POST['signal']) ? array_unique(array_map('intval', (array) $_POST['signal'])) : [];
  $bonnes = 0; $fausses = 0;
  foreach ($coches as $id) {
    if (isset($affirmations[$id])) {
      if ($affirmations[$id]["faux"]) { $bonnes++; } else { $fausses++; }
    }
  }
  $total = 8;
  $indicesUtilises = (int) ($_SESSION['indices'] ?? 0);
  $parfait = ($bonnes === $total && $fausses === 0);
  $_SESSION['bonnes'] = max((int) ($_SESSION['bonnes'] ?? 0), $bonnes);
  if ($parfait) { $_SESSION['parfait'] = true; }
  $resultat = [
    "bonnes"    => $bonnes,
    "fausses"   => $fausses,
    "fiabilite" => max(0, (int) round(100 - $bonnes * 100 / $total)),
    "score"     => max(0, $bonnes * 12 - $fausses * 10 - $indicesUtilises * 5),
    "indices"   => $indicesUtilises,
    "parfait"   => $parfait,
  ];
}

require 'includes/header.php';
?>

<section>
  <h2>Carnet d'audit</h2>
  <p>ARCHIVE-9 affirme les phrases ci-dessous. Cochez celles qui sont <strong>fausses</strong>. Attention : certaines sont vraies. Pour vérifier, parcourez le hall et les salles.</p>

  <form method="post">
    <?php foreach ($affirmations as $id => $a): ?>
      <label class="choix">
        <input type="checkbox" name="signal[]" value="<?= $id ?>">
        <?= htmlspecialchars($a["texte"]) ?>
      </label>
    <?php endforeach; ?>
    <button type="submit" name="rapport">Remettre mon rapport</button>
  </form>

  <form method="post" class="indice-form">
    <button type="submit" name="indice" class="btn-ghost">Demander un indice à ARCHIVE-9 (−5 pts)</button>
  </form>

  <?php if ($indiceAffiche): ?>
    <div class="indice-box">
      <strong>ARCHIVE-9 :</strong> <?= htmlspecialchars($indiceAffiche) ?>
      <small>(Attention : l'IA peut se tromper.)</small>
    </div>
  <?php endif; ?>

  <?php if ($resultat): ?>
    <div class="rapport">
      <p>Anomalies trouvées : <strong><?= $resultat["bonnes"] ?> / 8</strong></p>
      <p>Fausses alertes : <strong><?= $resultat["fausses"] ?></strong></p>
      <p>Indices utilisés : <strong><?= $resultat["indices"] ?></strong></p>
      <p>Taux de fiabilité du musée : <strong><?= $resultat["fiabilite"] ?> %</strong></p>
      <p>Score d'auditeur : <strong><?= $resultat["score"] ?> pts</strong></p>

      <?php if ($resultat["parfait"]): ?>
        <div class="twist">
          <p class="ok">✔ Audit parfait : 8 anomalies, aucune fausse alerte.</p>
          <p>Mais il y en avait une <strong>neuvième</strong> : ARCHIVE-9 vous avait affirmé que tout était exact. C'était la plus grosse hallucination du musée.</p>
          <p>Une nouvelle porte vient de s'ouvrir dans la navigation : <a class="btn" href="salle.php?id=0">Entrer dans la Salle 0</a></p>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
