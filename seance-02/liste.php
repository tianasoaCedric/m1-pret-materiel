<?php
require __DIR__ . '/inc/db.php';

$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';

$pdo = connecter();
$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
$requete->execute(['q' => "%$q%"]);
$equipements = $requete->fetchAll();

$titre = 'Équipements';
$actif = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <h1 class="mb-4">Équipements</h1>

    <form class="row g-2 mb-4" action="liste.php" method="get">
      <div class="col">
        <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Désignation" aria-label="Rechercher une désignation">
      </div>
      <div class="col-auto">
        <button class="btn btn-primary" type="submit">Rechercher</button>
      </div>
    </form>

    <?php if ($equipements === []): ?>
      <p>Aucun équipement</p>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Référence</th>
            <th>Désignation</th>
            <th>État</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><?= pastille($eq['etat']) ?></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
