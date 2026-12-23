<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$actif = 'accueil';
require __DIR__ . '/inc/header.php';
?>
    <h1>Prêt de matériel</h1>
    <p>Consultez les équipements de l'université et enregistrez un prêt.</p>
    <a class="btn btn-primary" href="liste.php">Voir les équipements</a>
<?php require __DIR__ . '/inc/footer.php'; ?>
