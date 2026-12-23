<?php
require __DIR__ . '/inc/db.php';

// filter_input renvoie null si id est absent, false s'il n'est pas un entier
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$equipement = false;
$prets = [];

if (is_int($id)) {
    $pdo = connecter();
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $requete->execute(['id' => $id]);
    $equipement = $requete->fetch();

    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC');
    $requete->execute(['id' => $id]);
    $prets = $requete->fetchAll();
}

if (!$equipement) {
    http_response_code(404);
}

$titre = $equipement ? $equipement['reference'] . ' ' . $equipement['designation'] : 'Équipement introuvable';
$actif = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <p><a href="liste.php">← Retour à la liste</a></p>

    <?php if (!$equipement): ?>
    <div class="alert alert-danger">Équipement introuvable.</div>
    <?php else: ?>
    <div class="card mb-4">
      <div class="card-body">
        <h1 class="h4"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?> <?= pastille($equipement['etat']) ?></h1>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
        <?php endif; ?>
      </div>
    </div>

    <h2 class="h5">Historique des prêts</h2>
    <?php if ($prets === []): ?>
    <p>Aucun prêt</p>
    <?php else: ?>
    <ul>
      <?php foreach ($prets as $pret): ?>
      <li class="mb-2">
        <?= e($pret['emprunteur']) ?> · <?= dateFr($pret['date_sortie']) ?> → <?= dateFr($pret['date_retour_prevue']) ?>
        <?php if ($pret['date_retour_effective'] !== null): ?>
        · rendu le <?= dateFr($pret['date_retour_effective']) ?>
        <?php else: ?>
        · en cours
        <form class="d-inline" action="retour.php" method="post">
          <input type="hidden" name="pret" value="<?= (int) $pret['id'] ?>">
          <button class="btn btn-sm btn-outline-primary" type="submit">Enregistrer le retour</button>
        </form>
        <?php endif; ?>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <?php endif; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
