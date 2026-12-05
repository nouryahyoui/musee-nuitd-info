<?php
require 'includes/header.php';
$icones = [1 => '🩺', 2 => '🌍', 3 => '🚀'];
?>

<section class="hero">
  <p class="badge">Visite guidée · 2006 → 2046</p>
  <h2>Bienvenue au <span class="grad">Musée des Réussites</span></h2>
  <p>Je suis Léa, votre guide. Ce musée a été fondé en 2046 et il comporte 4 salles.</p>
  <p>Notre conservatrice, l'IA ARCHIVE-9, certifie que tout est exact. Votre mission : l'auditer.</p>
  <p class="secret"><?= htmlspecialchars($secrets['hall']) ?></p>

  <figure class="holo">
    <svg viewBox="0 0 200 160" width="220" role="img" aria-label="Hologramme d'une main">
      <rect x="50"  y="80" width="100" height="70" rx="18" fill="none" stroke="#5eead4" stroke-width="3"/>
      <rect x="52"  y="30" width="12" height="55" rx="6" fill="none" stroke="#5eead4" stroke-width="3"/>
      <rect x="68"  y="15" width="12" height="70" rx="6" fill="none" stroke="#5eead4" stroke-width="3"/>
      <rect x="84"  y="8"  width="12" height="77" rx="6" fill="none" stroke="#5eead4" stroke-width="3"/>
      <rect x="100" y="12" width="12" height="73" rx="6" fill="none" stroke="#5eead4" stroke-width="3"/>
      <rect x="116" y="22" width="12" height="63" rx="6" fill="none" stroke="#5eead4" stroke-width="3"/>
      <rect x="132" y="35" width="12" height="50" rx="6" fill="none" stroke="#5eead4" stroke-width="3"/>
    </svg>
    <figcaption>Hologramme d'accueil</figcaption>
  </figure>
</section>

<h3 class="titre-section">Les <span class="grad">collections</span></h3>
<p class="sous-titre">Passez la souris (ou cliquez) sur une carte pour la retourner.</p>

<div class="ring-wrap">
  <div class="ring">
    <?php $i = 0; foreach ($salles as $id => $s): ?>
      <label class="flip" style="--i: <?= $i ?>">
        <input type="checkbox">
        <div class="carte">
          <div class="face avant">
            <span class="icone"><?= $icones[$id] ?? '✨' ?></span>
            <strong><?= htmlspecialchars($s["titre"]) ?></strong>
            <small>Salle <?= $id ?></small>
          </div>
          <div class="face arriere">
            <p><?= htmlspecialchars($s["texte"]) ?></p>
            <a class="btn" href="salle.php?id=<?= $id ?>">Entrer →</a>
          </div>
        </div>
      </label>
    <?php $i++; endforeach; ?>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
