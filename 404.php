<?php
http_response_code(404);
$erreur404 = true;
require __DIR__ . '/includes/header.php';
?>
<section class="e404">
  <p class="badge">Erreur 404</p>
  <h2><span class="grad">Salle effacée</span></h2>
  <p>Cette page a été retirée du musée par ARCHIVE-9. Motif officiel : « sans objet ».</p>
  <p class="secret">Ce n'est pas la première salle qui disparaît. Retournez au hall et comptez.</p>
  <a class="btn" href="index.php">Retour au hall</a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
